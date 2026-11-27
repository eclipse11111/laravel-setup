<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory()->count(3)->create();
        $statuses = ['new', 'in_progress', 'done', 'new', 'in_progress',];
        foreach ($users as $user) {
            $projects = Project::factory()->count(2)->for($user)->create();
            foreach ($projects as $project) {
                foreach ($statuses as $status) {
                    $assignee = $users->where('id', '!=', $user->id)->random();

                    $task = Task::factory()->create([
                        'project_id' => $project->id,
                        'author_id' => $user->id,
                        'assigned_to' => $assignee->id,
                        'status' => $status,
                    ]);

                    $commentAuthors = $users
                        ->shuffle()
                        ->take(random_int(2, 3));

                    foreach ($commentAuthors as $commentUser) {
                        Comment::factory()->create([
                            'task_id' => $task->id,
                            'user_id' => $commentUser->id,
                        ]);
                    }
                }
            }
        }
    }
}
