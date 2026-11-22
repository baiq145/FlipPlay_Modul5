<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Media;
use App\Models\Member;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $media1 = Media::create([
            'title' => 'Demon Slayer',
            'type' => 'Anime',
            'genre' => 'Action',
            'description' => 'Anime aksi tentang Tanjiro dan perjalanan menjadi pembasmi iblis.',
            'release_year' => 2019,
        ]);

        $media2 = Media::create([
            'title' => 'Your Name',
            'type' => 'Anime',
            'genre' => 'Romance',
            'description' => 'Film anime romantis tentang dua remaja yang mengalami pertukaran tubuh.',
            'release_year' => 2016,
        ]);

        $media3 = Media::create([
            'title' => 'Sweet Home',
            'type' => 'Series',
            'genre' => 'Horror',
            'description' => 'Serial tentang penghuni apartemen yang menghadapi fenomena monster.',
            'release_year' => 2020,
        ]);

        $media4 = Media::create([
            'title' => 'One Piece',
            'type' => 'Anime',
            'genre' => 'Adventure',
            'description' => 'Petualangan Monkey D. Luffy dan kru Topi Jerami mencari One Piece.',
            'release_year' => 1999,
        ]);

        $member1 = Member::create([
            'name' => 'Alice',
            'email' => 'alice@flipplay.test',
        ]);

        $member2 = Member::create([
            'name' => 'Bob',
            'email' => 'bob@flipplay.test',
        ]);

        $member1->media()->attach([
            $media1->id,
            $media2->id,
        ]);

        $member2->media()->attach([
            $media1->id,
            $media3->id,
        ]);
    }
}