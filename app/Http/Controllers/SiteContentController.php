<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\HeroImage;
use App\Models\Image;
use App\Models\LandingPage;
use App\Models\SocialMedia;
use App\Models\Team;
use Illuminate\Http\Request;

class SiteContentController extends Controller
{
    use ManagesRecords;

    public const MAX_HERO = 4; // uploaded home banner images (plus the one fixed image = 5 in total)

    private const IMAGE = 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096';

    private const TEAM_RULES = [
        'name' => 'required|string|max:100',
        'position' => 'required|string|max:150',
        'facebook' => 'nullable|url',
        'instagram' => 'nullable|url',
        'image' => self::IMAGE,
    ];

    private const SOCIAL_FIELDS = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'tiktok', 'video_link'];

    // ---- Social Media ----
    public function editSocial()
    {
        return view('admin.social.edit', ['social' => SocialMedia::first()]);
    }

    public function updateSocial(Request $request)
    {
        $rules = array_fill_keys(self::SOCIAL_FIELDS, 'nullable|url');
        $this->saveSingleton(SocialMedia::class, $request, $rules);

        return back()->with('success', 'Social handles saved successfully.');
    }

    // ---- Landing Page ----
    public function editLanding()
    {
        return view('admin.landing.edit', ['landing' => LandingPage::first()]);
    }

    public function updateLanding(Request $request)
    {
        $this->saveSingleton(LandingPage::class, $request, [
            'welcome_heading' => 'nullable|string|max:255',
            'welcome_bio' => 'nullable|string|max:255',
            'about_heading' => 'nullable|string|max:255',
            'about_info' => 'nullable|string',
            'about_img' => 'nullable|image|max:4096',
            'phone' => 'nullable|string|max:20|regex:/^[0-9+\-\(\) ]+$/',
            'email' => 'required|string|email|max:255',
            'address' => 'nullable|string|max:300',
        ], 'about_img');

        return back()->with('success', 'Record updated successfully.');
    }

    // ---- Team ----
    public function createTeam()
    {
        return view('admin.team.create', [
            'teams' => Team::latest()->paginate(10),
            'teamAuth' => $this->lastTouched(Team::class),
        ]);
    }

    public function storeTeam(Request $request)
    {
        $this->storeRecord(Team::class, $request, self::TEAM_RULES);

        return back()->with('success', 'Record created successfully.');
    }

    public function editTeam(Team $team)
    {
        return view('admin.team.edit', compact('team'));
    }

    public function updateTeam(Request $request, Team $team)
    {
        $this->updateRecord($team, $request, self::TEAM_RULES);

        return redirect()->route('team.create')->with('success', 'Record updated successfully!');
    }

    public function deleteTeam(Team $team)
    {
        $this->deleteRecord($team);

        return redirect()->route('team.create')->with('success', 'Record deleted successfully!');
    }

    // ---- Gallery Images ----
    public function createImage()
    {
        return view('admin.images.create', [
            'groups' => Image::latest()->paginate(10),
            'groupAuth' => $this->lastTouched(Image::class),
        ]);
    }

    public function storeImage(Request $request)
    {
        $this->storeRecord(Image::class, $request, [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'short_bio' => 'nullable|string',
        ]);

        return back()->with('success', 'Record created successfully.');
    }

    public function editImage(Image $group)
    {
        return view('admin.images.edit', compact('group'));
    }

    public function updateImage(Request $request, Image $group)
    {
        $this->updateRecord($group, $request, ['image' => self::IMAGE, 'short_bio' => 'nullable|string']);

        return redirect()->route('images.create')->with('success', 'Record updated successfully!');
    }

    public function deleteImage(Image $group)
    {
        $this->deleteRecord($group);

        return redirect()->route('images.create')->with('success', 'Record deleted successfully!');
    }

    // ---- Hero Images ----
    public function createHeroImage()
    {
        return view('admin.hero.create', [
            'heros' => HeroImage::latest()->get(),
            'maxHero' => self::MAX_HERO,
            'heroAuth' => $this->lastTouched(HeroImage::class),
        ]);
    }

    public function storeHeroImage(Request $request)
    {
        if (HeroImage::count() >= self::MAX_HERO) {
            return back()->with('error', 'Maximum reached: the home banner already has '.(self::MAX_HERO + 1).' images. Delete one to add another.');
        }

        $this->storeRecord(HeroImage::class, $request, [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        return back()->with('success', 'Record created successfully.');
    }

    public function deleteHeroImage(HeroImage $hero)
    {
        $this->deleteRecord($hero);

        return redirect()->route('hero.create')->with('success', 'Record deleted successfully!');
    }
}
