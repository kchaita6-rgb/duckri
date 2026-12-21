{{-- Partial การ์ดแสดงสถานะใบเสนอราคา (QT) / ใบสั่งซื้อ (PO) พร้อมป้ายสีตามโทนสถานะ (warning/info/primary/success/danger) --}}
@php
	$tTone = $item['status_tone'] ?? 'info';
	$toneStyles = [
		'warning' => ['bg' => '#fff7ed', 'fg' => '#c2410c', 'border' => '#fed7aa'],
		'info'    => ['bg' => '#eff6ff', 'fg' => '#1d4ed8', 'border' => '#bfdbfe'],
		'primary' => ['bg' => '#ecfdf5', 'fg' => '#047857', 'border' => '#a7f3d0'],
		'success' => ['bg' => '#dcfce7', 'fg' => '#166534', 'border' => '#86efac'],
		'danger'  => ['bg' => '#fef2f2', 'fg' => '#b91c1c', 'border' => '#fecaca'],
	];
	$st = $toneStyles[$tTone] ?? $toneStyles['info'];
	$isCancelled = ($item['record_type'] === 'order' && (int)$item['status'] === 4)
		|| ($item['record_type'] === 'quotation' && (int)$item['status'] === 2);
@endphp

<article class="dr-track-card" data-order-code="{{ strtolower($item['code'] . ' ' . ($item['alt_code'] ?? '')) }}" style="background:#ffffff;border:1px solid #d1dbd3;border-radius:14px;padding:16px;display:flex;flex-direction:column;gap:12px;box-shadow:0 2px 10px rgba(15,23,42,0.04);">
	<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;flex-wrap:wrap;">
		<div style="display:flex;flex-direction:column;gap:3px;min-width:0;">
			<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
				<span style="font-family:'Source Code Pro',monospace;font-size:13px;font-weight:700;color:#005f2e;background:#eaf4ee;padding:2px 9px;border-radius:6px;">{{ $item['code'] }}</span>
				<span style="font-size:11.5px;font-weight:600;color:#475569;background:#f1f5f9;padding:2px 8px;border-radius:6px;">{{ $item['type_label'] }}</span>
			</div>
			@if(!empty($item['customer_name']) || !empty($item['company']))
				<div style="font-size:14px;font-weight:700;color:#0f172a;margin-top:2px;">
					{{ $item['company'] ?: $item['customer_name'] }}
					@if(!empty($item['company']) && !empty($item['customer_name']))
						<span style="font-weight:500;color:#475569;">({{ $item['customer_name'] }})</span>
					@endif
				</div>
			@endif
			<div style="font-size:12px;color:#64748b;">
				{{ __('commerce.tracking.date_requested') }} {{ $item['created_at'] }}
				@if(!empty($item['updated_at']) && $item['updated_at'] !== $item['created_at'])
					· {{ __('commerce.tracking.last_updated') }} <strong style="color:#334155;">{{ $item['updated_at'] }}</strong>
				@endif
			</div>
		</div>
		<span style="padding:5px 12px;border-radius:9999px;background:{{ $st['bg'] }};color:{{ $st['fg'] }};border:1px solid {{ $st['border'] }};font-size:12px;font-weight:700;white-space:nowrap;">
			{{ $item['status_label'] }}
		</span>
	</div>

	@if(!$isCancelled && !empty($item['steps']))
		<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px;padding-top:2px;">
			@foreach($item['steps'] as $step)
				<div style="display:flex;flex-direction:column;gap:4px;">
					<div style="height:6px;border-radius:9999px;background:{{ !empty($step['done']) ? '#005f2e' : '#e2e8f0' }};"></div>
					<span style="font-size:11px;font-weight:600;color:{{ !empty($step['done']) ? '#005f2e' : '#64748b' }};line-height:1.25;">{{ $step['label'] }}</span>
				</div>
			@endforeach
		</div>
	@endif

	@if(!empty($item['tracking_number']) || !empty($item['admin_note']))
		<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;display:flex;flex-direction:column;gap:4px;font-size:12.5px;">
			@if(!empty($item['tracking_number']))
				<div>
					<strong style="color:#0f172a;">{{ __('commerce.tracking.tracking_label') }}</strong>
					<span style="font-family:'Source Code Pro',monospace;font-weight:700;color:#005f2e;">{{ $item['tracking_number'] }}</span>
				</div>
			@endif
			@if(!empty($item['admin_note']))
				<div style="color:#334155;">
					<strong style="color:#0f172a;">{{ __('commerce.tracking.admin_note_label') }}</strong> {{ $item['admin_note'] }}
				</div>
			@endif
		</div>
	@endif

	@if(!empty($item['linked_project']))
		@php $proj = $item['linked_project']; @endphp
		<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 12px;display:flex;flex-direction:column;gap:6px;font-size:12.5px;">
			<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
				<div>
					<strong style="color:#166534;">{{ __('commerce.tracking.project_label') }}</strong>
					<span style="color:#0f172a;font-weight:600;">{{ $proj['name'] }}</span>
				</div>
				<span style="background:#dcfce7;color:#166534;border-radius:9999px;padding:2px 10px;font-size:11.5px;font-weight:700;">
					{{ $proj['status_label'] }} ({{ $proj['progress'] }}%)
				</span>
			</div>
			<div style="height:6px;border-radius:9999px;background:#dcfce7;overflow:hidden;">
				<div style="height:100%;width:{{ $proj['progress'] }}%;background:#15803d;"></div>
			</div>
			@if(!empty($proj['due_date']))
				<div style="font-size:11.5px;color:#166534;">{{ __('commerce.tracking.due_date') }} {{ $proj['due_date'] }}</div>
			@endif
		</div>
	@endif

	@if(!empty($item['items']))
		<div style="background:#f2f4f3;border-radius:10px;padding:10px 12px;display:flex;flex-direction:column;gap:5px;font-size:12.5px;">
			<div style="font-size:11.5px;font-weight:700;color:#475569;">{{ __('commerce.tracking.items_heading') }}</div>
			@foreach($item['items'] as $line)
				<div style="display:flex;justify-content:space-between;gap:10px;align-items:baseline;">
					<span style="color:#191c1c;">
						{{ $line['name'] }}
						@if(!empty($line['detail']))
							<small style="color:#64748b;">({{ $line['detail'] }})</small>
						@endif
					</span>
					<span style="font-family:'Source Code Pro',monospace;color:#334155;white-space:nowrap;">
						x {{ $line['amount'] }}
						@if(!empty($item['is_owner']) && isset($line['price']) && $line['price'] > 0)
							· ฿{{ number_format((float)$line['price'] * (int)$line['amount'], 2) }}
						@endif
					</span>
				</div>
			@endforeach
			@if($item['record_type'] === 'order' && !empty($item['is_owner']) && isset($item['total_cost']))
				<div style="display:flex;justify-content:space-between;border-top:1px solid #d9e2dc;padding-top:6px;margin-top:2px;font-weight:700;color:#0f172a;">
					<span>{{ __('commerce.tracking.total_incl_vat') }}</span>
					<span>฿{{ number_format((float)$item['total_cost'], 2) }}</span>
				</div>
			@endif
		</div>
	@endif

	<div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding-top:2px;">
		@if(!empty($item['detail_url']))
			<a href="{{ $item['detail_url'] }}" class="btn btn-sm btn-success" style="background:#005f2e;border-color:#005f2e;border-radius:9999px;padding:6px 14px;font-size:12px;font-weight:600;color:#fff;">{{ __('commerce.tracking.view_detail_btn') }}</a>
		@endif
		@if($item['record_type'] === 'quotation' && !empty($item['is_owner']) && !empty($item['pdf_path']))
			<a href="/quotation/download/{{ $item['id'] }}" target="_blank" class="btn btn-sm btn-danger" style="border-radius:9999px;padding:6px 14px;font-size:12px;font-weight:600;color:#fff;">
				<i class="fa-solid fa-file-pdf mr-1"></i> ดาวน์โหลดใบเสนอราคา (PDF)
			</a>
		@endif
		@if(!empty($item['cancel_url']))
			<a href="{{ $item['cancel_url'] }}" class="btn btn-sm btn-outline-danger" style="border-radius:9999px;padding:6px 14px;font-size:12px;font-weight:600;" onclick="return confirm(@json(__('commerce.portal.confirm_cancel')));">{{ __('commerce.tracking.cancel_btn') }}</a>
		@endif
		<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success" style="border-radius:9999px;padding:6px 14px;font-size:12px;font-weight:600;border-color:#005f2e;color:#005f2e;">{{ __('commerce.tracking.contact_line') }}</a>
	</div>
</article>
