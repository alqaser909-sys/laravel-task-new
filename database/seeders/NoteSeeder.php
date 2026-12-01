<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $tags = Tag::all();

        if ($users->isEmpty() || $tags->isEmpty()) {
            throw new \RuntimeException(
                'Users and Tags must be seeded before Notes.'
            );
        }

        for ($i = 0; $i < 20; $i++) {

            $note = Note::factory()->create([
                'user_id' => $users->random()->id,
            ]);

            $selectedTags = $tags->random(rand(1, 3));

            $note->tags()->attach($selectedTags->modelKeys());
        }
    }
}
