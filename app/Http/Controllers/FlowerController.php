<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class FlowerController extends Controller
{
    private $flowers = [
        1 => [
            'id' => 1,
            'name' => 'Red Rose',
            'scientific_name' => 'Rosa rubiginosa',
            'price' => 45.00,
            'description' => 'Classic red roses symbolizing love and romance. Perfect for anniversaries and special occasions.',
            'care' => 'Keep in fresh water, change daily. Trim stems at an angle.',
            'availability' => 'In Stock',
            'image' => 'red-rose.jpg'
        ],
        2 => [
            'id' => 2,
            'name' => 'Sunflower',
            'scientific_name' => 'Helianthus annuus',
            'price' => 35.00,
            'description' => 'Bright and cheerful sunflowers that bring joy to any room. Symbolizes adoration and loyalty.',
            'care' => 'Place in direct sunlight. Water when soil feels dry.',
            'availability' => 'In Stock',
            'image' => 'sunflower.jpg'
        ],
        3 => [
            'id' => 3,
            'name' => 'Tulip',
            'scientific_name' => 'Tulipa gesneriana',
            'price' => 40.00,
            'description' => 'Elegant tulips available in various colors. Represents perfect love and spring renewal.',
            'care' => 'Keep cool, away from direct sunlight. Change water every 2 days.',
            'availability' => 'In Stock',
            'image' => 'tulip.jpg'
        ],
        4 => [
            'id' => 4,
            'name' => 'Orchid',
            'scientific_name' => 'Phalaenopsis',
            'price' => 65.00,
            'description' => 'Exotic and long-lasting orchids. Symbol of luxury, beauty, and strength.',
            'care' => 'Water once a week. Provide indirect light and good air circulation.',
            'availability' => 'In Stock',
            'image' => 'orchid.jpg'
        ],
        5 => [
            'id' => 5,
            'name' => 'Lily',
            'scientific_name' => 'Lilium candidum',
            'price' => 50.00,
            'description' => 'Fragrant white lilies representing purity and refined beauty. Perfect for weddings.',
            'care' => 'Remove pollen to prevent staining. Keep in cool location.',
            'availability' => 'In Stock',
            'image' => 'lily.jpg'
        ],
        6 => [
            'id' => 6,
            'name' => 'Carnation',
            'scientific_name' => 'Dianthus caryophyllus',
            'price' => 30.00,
            'description' => 'Long-lasting carnations in vibrant colors. Symbolizes fascination and distinction.',
            'care' => 'Remove leaves below water line. Recut stems every few days.',
            'availability' => 'In Stock',
            'image' => 'carnation.jpg'
        ],
        7 => [
            'id' => 7,
            'name' => 'Peony',
            'scientific_name' => 'Paeonia lactiflora',
            'price' => 70.00,
            'description' => 'Lush and romantic peonies. Represents prosperity, good fortune, and happy marriage.',
            'care' => 'Keep in cool room. Change water daily and trim stems.',
            'availability' => 'Seasonal',
            'image' => 'peony.jpg'
        ],
        8 => [
            'id' => 8,
            'name' => 'Daisy',
            'scientific_name' => 'Bellis perennis',
            'price' => 25.00,
            'description' => 'Cheerful daisies symbolizing innocence and purity. Perfect for brightening any space.',
            'care' => 'Water regularly. Enjoys full sun to partial shade.',
            'availability' => 'In Stock',
            'image' => 'daisy.jpg'
        ]
    ];

    public function index()
    {
        return view('flowers.index', ['flowers' => $this->flowers]);
    }

    public function show($id)
    {
        $flower = $this->flowers[$id] ?? null;

        if (!$flower) {
            abort(404, 'Flower not found');
        }

        return view('flowers.show', ['flower' => $flower]);
    }

    public function sendFlowerDetails(Request $request)
    {
        $validated = $request->validate([
            'flower_id' => 'required|integer',
            'email' => 'required|email'
        ]);

        $flower = $this->flowers[$validated['flower_id']] ?? null;

        if (!$flower) {
            return back()->with('error', 'Flower not found');
        }

        try {
            // Send email using a closure instead of Mailable class
            Mail::send('emails.flower-details', ['flower' => $flower], function ($message) use ($validated, $flower) {
                $message->to($validated['email'])
                        ->subject('Flower Details: ' . $flower['name']);
            });

            return back()->with('success', 'Flower details sent successfully to ' . $validated['email']);
        } catch (\Exception $e) {
            Log::error('Failed to send flower email: ' . $e->getMessage());
            return back()->with('error', 'Failed to send email. Please check your email configuration.');
        }
    }
}