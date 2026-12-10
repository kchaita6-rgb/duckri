<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\address;
use App\Models\purchase_order;
use App\Models\quatation;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Strictly resolve a customer member (user_type = 1) or abort with 404.
     * Prevents IDOR against staff/admin accounts (user_type = 4 / 8).
     *
     * @param  mixed $id
     * @return users
     */
    protected function findCustomerOrFail($id): users
    {
        return users::where('user_type', 1)->findOrFail((int) $id);
    }

    /**
     * Mask email address for PDPA-safe list display (e.g. m***@domain.com).
     *
     * @param  string|null $email
     * @return string
     */
    public static function maskEmail(?string $email): string
    {
        $trimmed = trim((string) $email);
        if ($trimmed === '') {
            return '-';
        }

        $atPos = strrpos($trimmed, '@');
        if ($atPos === false || $atPos === strlen($trimmed) - 1) {
            $first = function_exists('mb_substr') ? mb_substr($trimmed, 0, 1, 'UTF-8') : substr($trimmed, 0, 1);
            return $first . '***';
        }

        $local = substr($trimmed, 0, $atPos);
        $domain = substr($trimmed, $atPos + 1);
        if ($local === '') {
            return '***@' . $domain;
        }

        $first = function_exists('mb_substr') ? mb_substr($local, 0, 1, 'UTF-8') : substr($local, 0, 1);
        return $first . '***@' . $domain;
    }

    /**
     * Mask phone number for PDPA-safe list display.
     * - >= 7 digits: 08x-xxx-1234
     * - 3..6 digits: 1xx4
     * - 1..2 digits: xx
     * - empty: -
     *
     * @param  string|null $phone
     * @return string
     */
    public static function maskPhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '' || $digits === null) {
            return '-';
        }

        $len = strlen($digits);
        if ($len >= 7) {
            return substr($digits, 0, 2) . 'x-xxx-' . substr($digits, -4);
        }

        if ($len >= 3) {
            return substr($digits, 0, 1) . str_repeat('x', $len - 2) . substr($digits, -1);
        }

        return str_repeat('x', $len);
    }

    /**
     * Display paginated customer members list with server-side filters and masked PII.
     *
     * @param  Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = users::where('user_type', 1);

        $levelFilter = (string) $request->query('level', '');
        if ($levelFilter !== '' && in_array($levelFilter, ['1', '2', '3'], true)) {
            $query->where('level', (int) $levelFilter);
        } else {
            $levelFilter = '';
        }

        $statusFilter = (string) $request->query('status', '');
        if ($statusFilter !== '' && in_array($statusFilter, ['0', '1'], true)) {
            $query->where('status', (int) $statusFilter);
        } else {
            $statusFilter = '';
        }

        $searchTerm = trim((string) $request->session()->get('members_filter_q', ''));
        if ($searchTerm !== '') {
            $query->where(function ($sub) use ($searchTerm) {
                if (ctype_digit($searchTerm)) {
                    $sub->orWhere('id', (int) $searchTerm);
                }
                $like = '%' . $searchTerm . '%';
                $sub->orWhere('username', 'like', $like)
                    ->orWhere('firstname', 'like', $like)
                    ->orWhere('surname', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            });
        }

        $members = $query->orderByDesc('id')
            ->paginate(15)
            ->appends($request->only(['level', 'status']));

        $memberIds = $members->pluck('id')->all();
        $addressCounts = [];
        if (!empty($memberIds)) {
            $addressCounts = address::select('user_id', DB::raw('COUNT(*) as cnt'))
                ->whereIn('user_id', $memberIds)
                ->groupBy('user_id')
                ->pluck('cnt', 'user_id')
                ->all();
        }

        $displaySearchTerm = $searchTerm;
        $isMaskedFilter = false;
        if ($searchTerm !== '') {
            if (strpos($searchTerm, '@') !== false) {
                $displaySearchTerm = self::maskEmail($searchTerm);
                $isMaskedFilter = true;
            } elseif (preg_match('/^\+?\d[\d\s\-]{5,}$/', $searchTerm) === 1) {
                $displaySearchTerm = self::maskPhone($searchTerm);
                $isMaskedFilter = true;
            }
        }

        return view('new-backend.members', [
            'members' => $members,
            'addressCounts' => $addressCounts,
            'filters' => [
                'level' => $levelFilter,
                'status' => $statusFilter,
                'q' => $searchTerm,
                'q_display' => $displaySearchTerm,
                'q_is_masked' => $isMaskedFilter,
            ],
        ]);
    }

    /**
     * Store or clear keyword filter in session so zero PII appears in URLs.
     *
     * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function filter(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:120',
            'reset' => 'nullable',
            'level' => 'nullable|string|max:4',
            'status' => 'nullable|string|max:4',
        ]);

        $reset = (string) ($validated['reset'] ?? '');
        $q = trim((string) ($validated['q'] ?? ''));

        if ($reset === '1' || $q === '') {
            $request->session()->forget('members_filter_q');
        } else {
            $request->session()->put('members_filter_q', $q);
        }

        $queryParams = [];
        if ($reset !== '1') {
            $level = (string) ($validated['level'] ?? '');
            if (in_array($level, ['1', '2', '3'], true)) {
                $queryParams['level'] = $level;
            }
            $status = (string) ($validated['status'] ?? '');
            if (in_array($status, ['0', '1'], true)) {
                $queryParams['status'] = $status;
            }
        }

        $redirectUrl = '/new-backend/members';
        if (!empty($queryParams)) {
            $redirectUrl .= '?' . http_build_query($queryParams);
        }

        return redirect($redirectUrl);
    }

    /**
     * Show create member form.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('new-backend.members.create');
    }

    /**
     * Store a new customer member (user_type = 1).
     *
     * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'nullable|string|max:255',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'nullable|string|max:64',
            'surname' => 'nullable|string|max:64',
            'phone' => 'required|digits_between:9,10',
            'level' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:0,1',
            'password' => 'required|string|min:8|max:256|confirmed',
        ]);

        $member = new users();
        $member->email = $validated['email'];
        $member->username = isset($validated['username']) ? $validated['username'] : '';
        $member->prefix = isset($validated['prefix']) ? $validated['prefix'] : '';
        $member->firstname = isset($validated['firstname']) ? $validated['firstname'] : '';
        $member->surname = isset($validated['surname']) ? $validated['surname'] : '';
        $member->phone = $validated['phone'];
        $member->level = (int) $validated['level'];
        $member->status = (int) $validated['status'];
        $member->user_type = 1;
        $member->email_verify = 1;
        $member->password = Hash::make($validated['password']);
        $member->save();

        AuditLogger::log('member_created', 'users', $member->id, [
            'level' => $member->level,
            'status' => $member->status,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'เพิ่มสมาชิกใหม่เรียบร้อยแล้ว');
    }

    /**
     * Show member profile, addresses, password reset, and order summary.
     *
     * @param  mixed $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $member = $this->findCustomerOrFail($id);
        $addresses = address::where('user_id', $member->id)->orderByDesc('id')->get();
        $orders = purchase_order::where('user_id', $member->id)->orderByDesc('id')->take(20)->get();
        $orderCount = purchase_order::where('user_id', $member->id)->count();
        $completedTotal = (float) purchase_order::where('user_id', $member->id)->where('status', 3)->sum('total_cost');
        $orderStatusConfig = Config::get('globalconfig.order_status_text', []);

        return view('new-backend.members.show', [
            'member' => $member,
            'addresses' => $addresses,
            'orders' => $orders,
            'orderCount' => $orderCount,
            'completedTotal' => $completedTotal,
            'orderStatusConfig' => $orderStatusConfig,
        ]);
    }

    /**
     * Show edit form for a customer member.
     *
     * @param  mixed $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $member = $this->findCustomerOrFail($id);
        $addresses = address::where('user_id', $member->id)->orderByDesc('id')->get();

        return view('new-backend.members.edit', [
            'member' => $member,
            'addresses' => $addresses,
        ]);
    }

    /**
     * Update a customer member profile (user_type stays locked at 1).
     *
     * @param  Request $request
     * @param  mixed   $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $member = $this->findCustomerOrFail($id);

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member->id)],
            'username' => 'nullable|string|max:255',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'nullable|string|max:64',
            'surname' => 'nullable|string|max:64',
            'phone' => 'required|digits_between:9,10',
            'level' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:0,1',
        ]);

        $member->email = $validated['email'];
        $member->username = isset($validated['username']) ? $validated['username'] : '';
        $member->prefix = isset($validated['prefix']) ? $validated['prefix'] : '';
        $member->firstname = isset($validated['firstname']) ? $validated['firstname'] : '';
        $member->surname = isset($validated['surname']) ? $validated['surname'] : '';
        $member->phone = $validated['phone'];
        $member->level = (int) $validated['level'];
        $member->status = (int) $validated['status'];
        $member->user_type = 1;

        $changedFields = array_keys($member->getDirty());
        $member->save();

        AuditLogger::log('member_updated', 'users', $member->id, [
            'level' => $member->level,
            'status' => $member->status,
            'changed_fields' => $changedFields,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'อัปเดตข้อมูลสมาชิกเรียบร้อยแล้ว');
    }

    /**
     * Toggle or update a customer member active status.
     *
     * @param  Request $request
     * @param  mixed   $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Request $request, $id)
    {
        $member = $this->findCustomerOrFail($id);

        $validated = $request->validate([
            'status' => 'required|integer|in:0,1',
        ]);

        $member->status = (int) $validated['status'];
        $member->save();

        AuditLogger::log('member_status_updated', 'users', $member->id, [
            'status' => $member->status,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'อัปเดตสถานะสมาชิกเรียบร้อยแล้ว');
    }

    /**
     * Delete a customer member and owned addresses if no order/quotation history exists.
     *
     * @param  Request $request
     * @param  mixed   $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $id)
    {
        $member = $this->findCustomerOrFail($id);

        $hasOrders = purchase_order::where('user_id', $member->id)->exists();
        $hasQuotations = quatation::where('user_id', $member->id)->exists();

        if ($hasOrders || $hasQuotations) {
            return redirect('/new-backend/members/' . $member->id)
                ->with('fail_status', 'ไม่สามารถลบสมาชิกที่มีประวัติคำสั่งซื้อหรือใบเสนอราคาได้ กรุณาระงับการใช้งานแทน');
        }

        $memberId = $member->id;
        $deletedAddresses = 0;

        DB::transaction(function () use ($member, &$deletedAddresses) {
            $deletedAddresses = address::where('user_id', $member->id)->delete();
            $member->delete();
        });

        AuditLogger::log('member_deleted', 'users', $memberId, [
            'deleted_addresses' => $deletedAddresses,
        ], $request);

        return redirect('/new-backend/members')
            ->with('red_status', 'ลบข้อมูลสมาชิกเรียบร้อยแล้ว');
    }

    /**
     * Reset a customer member password (admin action).
     *
     * @param  Request $request
     * @param  mixed   $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request, $id)
    {
        $member = $this->findCustomerOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:8|max:256|confirmed',
        ]);

        $member->password = Hash::make($validated['password']);
        $member->save();

        AuditLogger::log('member_password_reset', 'users', $member->id, [], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'รีเซ็ตรหัสผ่านสมาชิกเรียบร้อยแล้ว');
    }

    /**
     * Store a new shipping address for a customer member.
     *
     * @param  Request $request
     * @param  mixed   $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAddress(Request $request, $id)
    {
        $member = $this->findCustomerOrFail($id);

        $validated = $request->validate([
            'first_name' => 'nullable|string|max:64',
            'last_name' => 'nullable|string|max:64',
            'phone' => 'nullable|digits_between:9,10',
            'address1' => 'required|string|max:256',
            'address2' => 'required|string|max:256',
            'address3' => 'required|string|max:256',
            'postcode' => 'required|digits:5',
        ]);

        $addr = new address();
        $addr->user_id = $member->id;
        $addr->first_name = (isset($validated['first_name']) && $validated['first_name'] !== '')
            ? $validated['first_name']
            : ($member->firstname ?: '');
        $addr->last_name = (isset($validated['last_name']) && $validated['last_name'] !== '')
            ? $validated['last_name']
            : ($member->surname ?: '');
        $addr->phone = (isset($validated['phone']) && $validated['phone'] !== '')
            ? $validated['phone']
            : ($member->phone ?: '');
        $addr->address1 = $validated['address1'];
        $addr->address2 = $validated['address2'];
        $addr->address3 = $validated['address3'];
        $addr->postcode = $validated['postcode'];
        $addr->save();

        AuditLogger::log('member_address_created', 'address', $addr->id, [
            'member_id' => $member->id,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'เพิ่มที่อยู่จัดส่งเรียบร้อยแล้ว');
    }

    /**
     * Update a shipping address strictly owned by the target customer member.
     *
     * @param  Request $request
     * @param  mixed   $id
     * @param  mixed   $addressId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAddress(Request $request, $id, $addressId)
    {
        $member = $this->findCustomerOrFail($id);
        $addr = address::where('user_id', $member->id)
            ->where('id', (int) $addressId)
            ->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'nullable|string|max:64',
            'last_name' => 'nullable|string|max:64',
            'phone' => 'nullable|digits_between:9,10',
            'address1' => 'required|string|max:256',
            'address2' => 'required|string|max:256',
            'address3' => 'required|string|max:256',
            'postcode' => 'required|digits:5',
        ]);

        $addr->first_name = (isset($validated['first_name']) && $validated['first_name'] !== '')
            ? $validated['first_name']
            : ($member->firstname ?: '');
        $addr->last_name = (isset($validated['last_name']) && $validated['last_name'] !== '')
            ? $validated['last_name']
            : ($member->surname ?: '');
        $addr->phone = (isset($validated['phone']) && $validated['phone'] !== '')
            ? $validated['phone']
            : ($member->phone ?: '');
        $addr->address1 = $validated['address1'];
        $addr->address2 = $validated['address2'];
        $addr->address3 = $validated['address3'];
        $addr->postcode = $validated['postcode'];
        $addr->save();

        AuditLogger::log('member_address_updated', 'address', $addr->id, [
            'member_id' => $member->id,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'อัปเดตที่อยู่จัดส่งเรียบร้อยแล้ว');
    }

    /**
     * Delete a shipping address strictly owned by the target customer member.
     *
     * @param  Request $request
     * @param  mixed   $id
     * @param  mixed   $addressId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyAddress(Request $request, $id, $addressId)
    {
        $member = $this->findCustomerOrFail($id);
        $addr = address::where('user_id', $member->id)
            ->where('id', (int) $addressId)
            ->firstOrFail();

        $aid = $addr->id;
        $addr->delete();

        AuditLogger::log('member_address_deleted', 'address', $aid, [
            'member_id' => $member->id,
        ], $request);

        return redirect('/new-backend/members/' . $member->id)
            ->with('red_status', 'ลบที่อยู่จัดส่งเรียบร้อยแล้ว');
    }
}
