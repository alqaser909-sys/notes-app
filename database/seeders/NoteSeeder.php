<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Tag;
use App\Models\Note;
use Illuminate\Database\Seeder;
use RuntimeException;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $tags = Tag::all();
        if($users->isEmpty()) {
            throw new RuntimeException("No users Found.Run UserSeeder first");
    }
    if($tags->isEmpty()) {
        throw new RuntimeException("No tags found. Run TagSeeder first.");
    }
for($i = 0; $i < 50; $i++) {
$note= Note::factory()->create([
    'user_id'=>$users->random()->id]);
    $selectedTags=$tags->pluck('id')->shuffle()->take(random_int(1,3))->all();
    $note->tags()->attach($selectedTags);
}
}
}