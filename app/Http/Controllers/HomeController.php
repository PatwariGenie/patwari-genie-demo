<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        $marquee = (object) [
            'message' => '🎉 New: Instant Land Records! Click to download.',
            'hyperlink' => '#'
        ];
        $team = [
            (object)['name' => 'Garv Jain', 'role' => 'Technical Expert', 'phone' => '+91 XXXXX 56656', 'specialty' => 'App guidance & troubleshooting'],
            (object)['name' => 'S. Kumar', 'role' => 'Legal Expert', 'phone' => '+91 XXXXX 87865', 'specialty' => 'Land dispute & mutation help']
        ];
        $visitorCount = 128492;
        return view('home', compact('marquee', 'team', 'visitorCount'));
    }
}