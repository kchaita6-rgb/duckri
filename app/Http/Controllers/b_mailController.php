<?php
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Exception;

/* My include */
use App\Mail\DuckMail;

use Carbon\Carbon;

class b_mailController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function sendMail(Request $request) {

        $details = [
            "title" => "Hi K'Addiydoeh",
            'body' => "This is my body send from duckrider website"            
        ];
        $subject = "Normal notice2";
        $emailTo = "addiydoeh@gmail.com";
        \Mail::to($emailTo)            
            ->send(new DuckMail($details, $subject));
        
        if (\Mail::failures()) {
            return "Fail , Can't send Email";
        }

        return "Email has been sent";
    }
}



