<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingPageRequest;
use App\Models\LandingPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class LandingPageController extends Controller
{
    private const DIRECTORY = 'uploads/landing';

    public function index(): View
    {
        return view('admin.landing-pages.index', [
            'pages' => LandingPage::query()->withCount('orders')->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.landing-pages.create');
    }

    public function store(LandingPageRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['image'] = $this->storeImage($request->file('image'), 900);
        $data['certificate_image'] = $request->hasFile('certificate_image') ? $this->storeImage($request->file('certificate_image'), 900) : null;
        $data['reviews'] = $this->storeReviews($request, []);

        $page = DB::transaction(fn () => LandingPage::create($data));

        return to_route('admin.landing-pages.edit', $page)->with('success', 'Landing page saved');
    }

    public function edit(LandingPage $landingPage): View
    {
        return view('admin.landing-pages.edit', ['page' => $landingPage]);
    }

    public function update(LandingPageRequest $request, LandingPage $landingPage): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            File::delete(public_path($landingPage->image));
            $data['image'] = $this->storeImage($request->file('image'), 900);
        }

        if ($request->hasFile('certificate_image')) {
            File::delete(public_path((string) $landingPage->certificate_image));
            $data['certificate_image'] = $this->storeImage($request->file('certificate_image'), 900);
        }

        $kept = array_values(array_diff((array) $landingPage->reviews, (array) $request->input('remove_reviews', [])));

        foreach (array_diff((array) $landingPage->reviews, $kept) as $removed) {
            File::delete(public_path($removed));
        }

        $data['reviews'] = $this->storeReviews($request, $kept);

        $landingPage->update($data);

        return to_route('admin.landing-pages.edit', $landingPage)->with('success', 'Landing page updated');
    }

    public function toggle(LandingPage $landingPage): RedirectResponse
    {
        $landingPage->update(['is_active' => ! $landingPage->is_active]);

        return back()->with('success', $landingPage->is_active ? 'Landing page published' : 'Landing page hidden');
    }

    public function destroy(LandingPage $landingPage): RedirectResponse
    {
        foreach ([$landingPage->image, $landingPage->certificate_image, ...(array) $landingPage->reviews] as $path) {
            if ($path) {
                File::delete(public_path($path));
            }
        }

        $landingPage->delete();

        return to_route('admin.landing-pages.index')->with('success', 'Landing page deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(LandingPageRequest $request): array
    {
        $data = $request->safe()->except(['image', 'certificate_image', 'reviews', 'remove_reviews', 'benefits', 'faqs']);

        $data['benefits'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $request->input('benefits')))));

        $faqs = [];

        foreach (preg_split('/\R/', (string) $request->input('faqs')) as $line) {
            [$question, $answer] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

            if ($question !== '' && $answer !== '') {
                $faqs[] = ['q' => $question, 'a' => $answer];
            }
        }

        $data['faqs'] = $faqs;

        return $data;
    }

    /**
     * @param  list<string>  $kept
     * @return list<string>
     */
    private function storeReviews(LandingPageRequest $request, array $kept): array
    {
        foreach ((array) $request->file('reviews', []) as $file) {
            $kept[] = $this->storeImage($file, 700);
        }

        return $kept;
    }

    private function storeImage(UploadedFile $file, int $width): string
    {
        File::ensureDirectoryExists(public_path(self::DIRECTORY));

        $path = self::DIRECTORY.'/'.Str::uuid().'.webp';

        (new ImageManager(new Driver))
            ->read($file)
            ->scaleDown(width: $width)
            ->toWebp(85)
            ->save(public_path($path));

        return $path;
    }
}
