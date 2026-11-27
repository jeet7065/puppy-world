<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Shared business profile and catalog data for PUPPY'S WORLD.
     *
     * @return array<string, mixed>
     */
    public static function businessData(): array
    {
        $address = '6/12 Subhash Nagar, Near Cambridge Foundation School, Delhi – 110027';

        return [
            'name' => "PUPPY'S WORLD",
            'category' => 'Pet Grooming & Pet Care',
            'phone' => '+91 9711441767',
            'phone_href' => 'tel:+919711441767',
            'whatsapp_href' => 'https://wa.me/919711441767?text=' . rawurlencode("Hello PUPPY'S WORLD, I would like to enquire about pet grooming & care services."),
            'address' => $address,
            'maps_href' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode("PUPPY'S WORLD, " . $address),
            'services' => [
                [
                    'slug' => 'pet-bathing',
                    'title' => 'Pet Bathing',
                    'short' => "Cleaning and refreshing your pet's coat through a calm, comfortable bathing experience.",
                    'description' => "A thorough, soothing bath designed to clean and refresh your pet's coat while keeping them relaxed and comfortable throughout the session.",
                    'highlights' => ['Gentle coat cleansing', 'Calm, unhurried handling', 'Fresh and clean finish'],
                    'image' => 'assets/images/services/pet-bathing.jpg',
                    'alt' => "Golden Retriever puppy enjoying a gentle warm bubble bath",
                    'icon' => 'bath',
                ],
                [
                    'slug' => 'hair-cut-styling',
                    'title' => 'Hair Cut & Styling',
                    'short' => 'Thoughtful grooming and coat styling for a neat, tidy, and comfortable appearance.',
                    'description' => 'Tailored coat trimming and styling that keeps your pet looking neat and feeling comfortable every day, handled with patience and care.',
                    'highlights' => ['Breed-appropriate coat care', 'Neat, comfortable trim', 'Attentive grooming'],
                    'image' => 'assets/images/services/hair-cut-styling.jpg',
                    'alt' => "Fluffy Toy Poodle receiving a gentle coat trim and styling",
                    'icon' => 'scissors',
                ],
                [
                    'slug' => 'blow-dry',
                    'title' => 'Blow Dry',
                    'short' => 'Gentle drying after bathing for a soft, clean, and well-groomed finish.',
                    'description' => 'Careful, gentle drying following bath time so your companion leaves with a fluffy, clean, and well-groomed coat.',
                    'highlights' => ['Gentle post-bath drying', 'Smooth, fluffy coat finish', 'Comfort-first pace'],
                    'image' => 'assets/images/services/blow-dry.jpg',
                    'alt' => "Freshly bathed apricot Toy Poodle puppy enjoying a gentle blow dry",
                    'icon' => 'wind',
                ],
                [
                    'slug' => 'pet-boarding',
                    'title' => 'Pet Boarding',
                    'short' => 'Dedicated pet boarding service with caring, personal attention while you are away.',
                    'description' => 'A trustworthy pet boarding service offered by our team in Subhash Nagar, Delhi. Reach out to us to discuss your pet’s stay and individual needs.',
                    'highlights' => ['Caring personal attention', 'Trusted local team', 'Enquire for availability'],
                    'image' => 'assets/images/services/pet-boarding.jpg',
                    'alt' => "Relaxed puppy resting comfortably in a warm pet care lounge",
                    'icon' => 'home',
                ],
                [
                    'slug' => 'pigeon-drop',
                    'title' => 'Pigeon Drop',
                    'short' => "Available at PUPPY'S WORLD — contact our team directly for full details.",
                    'description' => "Please contact PUPPY'S WORLD directly on +91 9711441767 or via our enquiry form for complete details regarding our Pigeon Drop service.",
                    'highlights' => ['Direct enquiry available', 'Subhash Nagar, Delhi'],
                    'image' => 'assets/images/services/pigeon-drop.jpg',
                    'alt' => "PUPPY'S WORLD studio counter with a curious puppy",
                    'icon' => 'paw',
                ],
                [
                    'slug' => 'pet-food-home-delivery',
                    'title' => 'Pet Food Home Delivery',
                    'short' => 'Convenient delivery of pet food straight to your doorstep.',
                    'description' => 'Order your pet’s favourite food from our studio and enjoy convenient home delivery so your companion never runs out of their daily essentials.',
                    'highlights' => ['Convenient doorstep delivery', 'Wide selection in-store', 'Easy phone or WhatsApp ordering'],
                    'image' => 'assets/images/services/pet-food-delivery.jpg',
                    'alt' => "Packaged pet food bags and bowl beside a happy puppy waiting at the doorway",
                    'icon' => 'delivery',
                ],
            ],
            'gallery' => [
                [
                    'image' => 'assets/images/4.jpeg',
                    'title' => 'Bow-Tie Shih Tzu Makeover',
                    'category' => 'Grooming',
                    'alt' => "Happy family holding a freshly styled Shih Tzu puppy with a bow tie at Puppy's World",
                    'span' => 'tall',
                ],
                [
                    'image' => 'assets/images/1.jpeg',
                    'title' => 'Golden Retriever Puppy Care',
                    'category' => 'Dogs',
                    'alt' => "Two caretakers holding a fluffy Golden Retriever puppy inside Puppy's World",
                    'span' => 'normal',
                ],
                [
                    'image' => 'assets/images/2.jpeg',
                    'title' => 'Poodle & Persian Kitten',
                    'category' => 'Pet Care',
                    'alt' => "Pet parents holding an apricot poodle puppy and a grey Persian kitten in front of pet food shelves",
                    'span' => 'tall',
                ],
                [
                    'image' => 'assets/images/6.jpeg',
                    'title' => 'Fluffy Apricot Poodle Finish',
                    'category' => 'Grooming',
                    'alt' => "Man holding a freshly blow-dried curly apricot poodle puppy at Puppy's World",
                    'span' => 'normal',
                ],
                [
                    'image' => 'assets/images/5.jpeg',
                    'title' => 'Gentle Golden Companion',
                    'category' => 'Dogs',
                    'alt' => "Pet parent smiling while holding a Golden Retriever puppy at Puppy's World",
                    'span' => 'normal',
                ],
                [
                    'image' => 'assets/images/shop.jpeg',
                    'title' => "PUPPY'S WORLD Studio, Subhash Nagar",
                    'category' => 'Pet Care',
                    'alt' => "PUPPY'S WORLD Grooming Salon storefront in Subhash Nagar, Delhi",
                    'span' => 'wide',
                ],
            ],
        ];
    }

    public function home(): View
    {
        return view('pages.home', ['business' => self::businessData()]);
    }

    public function about(): View
    {
        return view('pages.about', ['business' => self::businessData()]);
    }

    public function services(): View
    {
        return view('pages.services', ['business' => self::businessData()]);
    }

    public function gallery(): View
    {
        return view('pages.gallery', ['business' => self::businessData()]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['business' => self::businessData()]);
    }
}
