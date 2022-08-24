<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\ClientContactFormSubmit;
use Illuminate\Http\Request;
use App\Mail\ContacFrom;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $title = 'Inicio';
        return view('home.index', compact('title'));
    }
    public function indexPortfolio()
    {
        $title = 'Portafolio';
        return view('portfolio.index', compact('title'));
    }
    public function portfoliosCase()
    {
        $title = 'Caso';
        return view('portfolio.case', compact('title'));
    }
    public function send_contact_form(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $contac_form = new ClientContactFormSubmit();
        try {
            $contac_form->fill($request->all());
            $contac_form->save();
            $objMail = new \stdClass();
            $objMail->sender_name = $contac_form->name;
            $objMail->sender_company = $contac_form->company;
            $objMail->sender_mail = $contac_form->email;
            $objMail->sender_phone = $contac_form->phone;
            $objMail->sender_mensaje = $contac_form->message;
            $objMail->sender_subject = $contac_form->contact_form_submit_subject->subject;
            $objMail->subject = 'Contacto desde pagina web';
            Mail::to('farcia@arciait.com')->bcc('galvarez@arciait.com')->send(new ContacFrom($objMail));
            $msg='Mensaje enviado correctamente';

        } catch (\PDOException $e) {
            return response()->json([
                'msg' => 'Error: ' . $e->getMessage(),
                'error' => true
            ]);
        } catch (\Exception $ex) {
            $msg = $ex->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'redirect' => $redirect
        ]);
    }

    public function changeLang($langCode): \Illuminate\Http\RedirectResponse
    {
        App::setLocale($langCode);
        session()->put("lang_code",$langCode);
        return redirect()->back();
    }
}
