<?php

namespace App\Http\Controllers;

use App\Rules\NoHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;
use RealRashid\SweetAlert\Facades\Alert;

class PublicController extends Controller
{
    public function homepage()
    {
        $about_us = DB::table('tbl_introduction')->first();
        $directorDetails = DB::table('biodata_of_officer_curator')
            ->where('is_active', 1)
            ->get();
        $sliders = DB::table('tbl_carouselslider')->get();

        $locale = app()->getLocale();

        $about_us_short = null;

        if ($about_us) {
            // Pick content based on locale
            $intro = $locale === 'hi'
                ? $about_us->introduction_hindi
                : $about_us->introduction_english;

            // Always extract first <p> only
            if (preg_match('/<p.*?<\/p>/s', $intro, $matches)) {
                $about_us_short = $matches[0];
                if ($locale == 'hi') {
                    $about_us_short = \Str::limit(strip_tags($intro), 552, '...');
                }
            } else {
                // Fallback if no <p> tags
                $about_us_short = \Str::limit(strip_tags($intro), 200, '...');
            }
        }

        // Director multilingual fields
        if ($directorDetails && $directorDetails->count()) {
            $directorDetails->transform(function ($director) use ($locale) {
                $director->fullname = $locale === 'hi'
                    ? $director->fullname_hindi
                    : $director->fullname_english;

                $director->designation_display = $locale === 'hi'
                    ? $director->designation_hindi
                    : $director->designation;

                return $director;
            });
        }

        $cm_governor_pic = DB::table('tbl_cm_profile')->where('is_active', 1)->where('is_visible', 1)->get();

        // CM & Governor multilingual fields
        if ($cm_governor_pic && $cm_governor_pic->count()) {
            $cm_governor_pic->transform(function ($person) use ($locale) {
                $person->name = $locale === 'hi' ? $person->cm_name_hi : $person->cm_name_en;
                $person->designation_display = $locale === 'hi' ? $person->designation_hi : $person->designation_en;
                return $person;
            });
        }



        return view('public.home-page', compact('about_us', 'about_us_short', 'directorDetails', 'sliders', 'cm_governor_pic'));
    }





    public function contactUsPage()
    {
        return view('admin.page-manage.add-contactUs');
    }

    public function getContactContentAjax(Request $request)
    {
        try {
            // Get the current locale from the app (set by SetLocale middleware)
            $locale = app()->getLocale();

            // Ensure we have a valid locale, fallback to 'en'
            $allowedLocales = ['en', 'hi'];
            if (!in_array($locale, $allowedLocales)) {
                $locale = 'en';
            }

            $chips = DB::select("
                SELECT
                    description_en, description_hi,
                    address_en, address_hi,
                    map_coordinates,
                    url_facebook, url_twitter, url_youtube
                FROM tbl_chips_details
                WHERE is_published = 1
                LIMIT 1
            ");

            if (empty($chips)) {
                return response()->json(['status' => false, 'message' => 'No content found.']);
            }

            $chip = $chips[0];

            // Prepare bilingual fields
            $description = $locale === 'hi' ? $chip->description_hi : $chip->description_en;
            $address = $locale === 'hi' ? $chip->address_hi : $chip->address_en;

            return response()->json([
                'status' => true,
                'locale' => $locale, // Include locale in response for debugging
                'description' => $description,
                'address' => $address,
                'map_coordinates' => $chip->map_coordinates,
                'url_facebook' => $chip->url_facebook,
                'url_twitter' => $chip->url_twitter,
                'url_youtube' => $chip->url_youtube,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => 'Server error.'], 500);
        }
    }

    public function historyConstitution()
    {
        return view('public.history-constitution');
    }
    public function aboutUsPage()
    {
        $about_us = DB::table('tbl_introduction')->first();
        $locale = app()->getLocale();

        $intro = $locale === 'hi'
            ? $about_us->introduction_hindi
            : $about_us->introduction_english;

        return view('public.about-us', compact('about_us', 'intro'));
    }
}
