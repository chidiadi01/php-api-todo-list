<?php

namespace Database\Factories;

use App\Models\Notifications;
use App\Models\TodoList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notifications>
 */
class NotificationsFactory extends Factory
{
    protected $model = Notifications::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'todo_list_id' => TodoList::factory(),
            'type' => 'todo',
            'title' => fake()->sentence(3),
            'message' => fake()->sentence(),
            'is_read' => false,
        ];
    }
}
