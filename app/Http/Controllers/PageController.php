<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $successMessage = 'Mesajınız bana ulaştı. En kısa sürede size dönüş yapacağım.';

        // Spam botları gizli alanı doldurur; sessizce başarılı gibi davranıyoruz
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('success', $successMessage);
        }

        $subjects = [
            'satilik'   => 'Satılık danışmanlığı',
            'kiralik'   => 'Kiralık danışmanlığı',
            'degerleme' => 'Değerleme',
            'yatirim'   => 'Yatırım danışmanlığı',
            'diger'     => 'Diğer',
        ];

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:80'],
            'email'   => ['required', 'email', 'max:120'],
            'phone'   => ['nullable', 'string', 'max:25', 'regex:/^[0-9+()\s-]*$/'],
            'subject' => ['required', 'in:' . implode(',', array_keys($subjects))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required'    => 'Lütfen adınızı ve soyadınızı yazın.',
            'email.required'   => 'Lütfen e-posta adresinizi yazın.',
            'email.email'      => 'Geçerli bir e-posta adresi girin.',
            'phone.regex'      => 'Telefon numarası yalnızca rakam ve + ( ) - karakterlerini içerebilir.',
            'subject.required' => 'Lütfen bir konu seçin.',
            'subject.in'       => 'Lütfen listeden bir konu seçin.',
            'message.required' => 'Lütfen mesajınızı yazın.',
            'message.min'      => 'Mesajınız en az 10 karakter olmalı.',
            'message.max'      => 'Mesajınız en fazla 2000 karakter olabilir.',
        ]);

        $body = "Ad Soyad: {$data['name']}\n"
              . "E-posta: {$data['email']}\n"
              . 'Telefon: ' . ($data['phone'] ?? '-') . "\n"
              . "Konu: {$subjects[$data['subject']]}\n\n"
              . "Mesaj:\n{$data['message']}";

        Mail::raw($body, function ($mail) use ($data) {
            $mail->to(config('mail.from.address'))
                 ->replyTo($data['email'], $data['name'])
                 ->subject('Web sitesinden yeni mesaj');
        });

        return redirect()->route('contact')->with('success', $successMessage);
    }
}