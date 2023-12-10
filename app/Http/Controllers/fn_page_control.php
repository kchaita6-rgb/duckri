<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class fn_page_control extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private static $menu = [
            'home' => ['activeBanner' => true, 'pageName'=> 'home',  'name_eng' => 'home',   'name_th' => 'หน้าแรก' , 'link' => '/'],
            'product' => [ 'activeBanner' => false,'pageName'=> 'product',  'name_eng' => 'product',   'name_th' => 'สินค้า' , 'link' => '/product'],
            'products' => [ 'activeBanner' => false,'pageName'=> 'products',  'name_eng' => 'products',   'name_th' => 'สินค้า' , 'link' => '/products'],
            'solutions' => [ 'activeBanner' => false,'pageName'=> 'solutions',  'name_eng' => 'solutions',   'name_th' => 'เครื่องจักร' , 'link' => '/solutions'],
            'solution' => [ 'activeBanner' => false,'pageName'=> 'solution',  'name_eng' => 'solution',   'name_th' => 'เครื่องจักร' , 'link' => '/solution'],
            'service' => [ 'activeBanner' => false,'pageName'=> 'service',  'name_eng' => 'service',   'name_th' => 'บริการ' , 'link' => '/service'],
            'blogs' => [ 'activeBanner' => false,'pageName'=> 'blogs',  'name_eng' => 'blogs',   'name_th' => 'บทความ' , 'link' => '/blogs'],
            'blog' => [ 'activeBanner' => false,'pageName'=> 'blog',  'name_eng' => 'blog',   'name_th' => 'บทความ' , 'link' => '/blog'],
            'contact' => [ 'activeBanner' => false,'pageName'=> 'contact',  'name_eng' => 'contact',   'name_th' => 'ติดต่อเรา' , 'link' => '/contact'],   
            'about' => [ 'activeBanner' => false,'pageName'=> 'about',  'name_eng' => 'about',   'name_th' => 'เกี่ยวกับเรา' , 'link' => '/about'],   
            'profile' => [ 'activeBanner' => false,'pageName'=> 'profile',  'name_eng' => 'profile',   'name_th' => 'โปรไฟล์' , 'link' => '/profile'],   
            'order_detail' => [ 'activeBanner' => false,'pageName'=> 'order_detail',  'name_eng' => 'order_detail',   'name_th' => 'โปรไฟล์' , 'link' => '/order_detail'],   
            'purchase_history' => [ 'activeBanner' => false,'pageName'=> 'purchase_history',  'name_eng' => 'purchase_history',   'name_th' => 'ประวิคการสั่งซื้อ' , 'link' => '/purchase_history'],   
            'security' => [ 'activeBanner' => false,'pageName'=> 'security',  'name_eng' => 'security',   'name_th' => 'ความปลอดภัย' , 'link' => '/security'],   
            'downloads' => [ 'activeBanner' => false,'pageName'=> 'downloads',  'name_eng' => 'downloads',   'name_th' => 'ดาว์โหลด / เอกสาร' , 'link' => '/downloads'],   


            

            'cart' => [ 'activeBanner' => false,'pageName'=> 'cart',  'name_eng' => 'cart',   'name_th' => 'ตะกร้าสินค้า' , 'link' => '/cart'],   
            'checkout' => [ 'activeBanner' => false,'pageName'=> 'checkout',  'name_eng' => 'checkout',   'name_th' => 'ชำระเงืน' , 'link' => '/checkout'],   
        ];

    private static $banner = [
            // "/frontend/img/banner_main.jpg",
            // "/frontend/img/banner_main02.jpg",
            // "/frontend/img/banner_main.jpg",
            // "/frontend/img/banner_main.jpg",
            // "/frontend/img/banner_main.jpg",
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main2.png",
        ];

    public function home(Request $request)
    {
        return self::getView($request, null);
    }
    public function product(Request $request)
    {
        return self::getView($request, null);
    }
    public function products(Request $request)
    {
        return self::getView($request, null);
    }
    public function solution(Request $request)
    {
        return self::getView($request, null);
    }
    public function solutions(Request $request)
    {
        return self::getView($request, null);
    }
    public function service(Request $request)
    {
        return self::getView($request, null);
    }
    public function contact(Request $request)
    {
        return self::getView($request, null);
    }
    public function blogs(Request $request)
    {
        return self::getView($request, null);
    }
    public function blog(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    public function cart(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    public function checkout(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    public function about(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }

    public function profile(Request $request)
    {
        return self::getView($request, $name = null);
    }
    public function security(Request $request)
    {
        return self::getView($request, null);
    }
    public function purchase_history(Request $request)
    {
        return self::getView($request, null);
    }
    public function order_detail(Request $request)
    {
        return self::getView($request, null);
    }
    public function downloads(Request $request)
    {
        return self::getView($request, null);
    }
    

    public function test_login(Request $request)
    {
        session()->put('user_id','1');
        return redirect('/');
    }

    public function logout(Request $request)
    {
        session()->forget('user_id');
        return redirect('/');
    }
    

    
    
    
    /* Internal function */
    public static function getView($request ,$subData= null){  
        $name = $request->route()->getActionMethod();
        // if(isset($request->msg)){
        //     self::setError('login_error',$request->msg);
        //     return redirect('/');
        // }

        if($name == 'blog'){
            $return = view('frontend/blog');
        }else{
           $return = view('frontend/'.$name);
        }

        $return->with(self::getMyContent($name, $subData, $request))
        ->with(self::getWebInformation($name,$subData));

        return  $return;

    }

    public static function getWebInformation($name=null,$subData='default'){
        $agent_name = 'default';
        if(env('AGENT_NAME')){
            $agent_name = env('AGENT_NAME');
        }
        // $blogObj = fn_blog::getBlog($agent_name, $subData);
        // if(false == $blogObj['is_blog']){
        //     $seo = new f_seoControl;
        //     $blogObj['seo_title'] = $seo->getTitle();
        //     $blogObj['seo_description'] = $seo->getDescription();
        // }
        $data = [
            // 'seo_title' => $blogObj['seo_title'],
            // 'seo_description' => $blogObj['seo_description'],
            // 'content' => $blogObj['content'],
            'banner' => self::$banner,
            'isLogin' => self::isLogin(),
            'login_error' => self::getError('login_error'),
            'menuList' => self::getMenu(),
            'mainPath' => env('MAIN_PATH_API'),
            'appPath' => env('APP_URL'),
            'next_path' => env('MAIN_PATH_API'),
            'isBlog' => ($name == 'blog'),
            'pageName' => $name,
            'detailPage' => self::getMenu($name),
            'agent_name' => env('AGENT_NAME'),
            'google_meta' => env('GOOGLE_META'),     
        ];
        if(session()->has('first_login')){
            $data['first_login'] = true;
            session()->forget('first_login');
        }
        return $data;
    }

    public static function setError($key, $err){
        session()->put($key,$err);
    }

    public static function getError($key){
        $err = session()->get($key);
        session()->forget($key);
        return $err;
    }

    public static function getMenu($name=null){
       
        if($name){
            if(isset(self::$menu[$name])){
                return self::$menu[$name];
            }else{
                return self::$menu['home'];
            }
        }else{
            return  self::$menu;
        }
        
    }

    public static function getMyContent($name, $subData = null, $request = null)
    {
        if ($name == self::$menu['home']['pageName']) { 
           
            // return $data;
        }
        else if ($name == self::$menu['blogs']['pageName']) { 
            // $data['myContent'] = fn_blog::getBlogsList(env('AGENT_NAME'));
            // return $data;
        }else if ($name == 'blog') {
            // $data['myContent'] = null;
            // return $data;
        }
        return null;
    }

    public static function isLogin(){
        return session()->has('user_id');
    }
}
