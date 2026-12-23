<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

/** File untuk mesin pencari. Dibuat dinamis supaya domain dan daftar artikel selalu benar. */
class SeoController extends Controller
{
    public function robots(): Response
    {
        // Halaman privat tidak diblokir di sini: crawler harus bisa membaca meta noindex-nya.
        return response("User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        return response()
            ->view('sitemap', ['articles' => Article::published()->latest('published_at')->get(['slug', 'updated_at'])])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
