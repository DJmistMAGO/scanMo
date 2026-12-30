<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizRoom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_hide_restore_and_delete_a_room(): void
    {
        $teacher = User::factory()->create();
        $room = $this->createRoom($teacher);

        $this->actingAs($teacher)
            ->post(route('rooms.hide', $room))
            ->assertRedirect();

        $this->assertNotNull($room->fresh()->hidden_at);

        $this->actingAs($teacher)
            ->post(route('rooms.restore', $room))
            ->assertRedirect();

        $this->assertNull($room->fresh()->hidden_at);

        $this->actingAs($teacher)
            ->delete(route('rooms.destroy', $room))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('quiz_rooms', ['id' => $room->id]);
    }

    public function test_hidden_rooms_are_not_shown_in_the_main_room_list(): void
    {
        $teacher = User::factory()->create();
        $visibleRoom = $this->createRoom($teacher);
        $hiddenRoom = $this->createRoom($teacher);
        $hiddenRoom->update(['hidden_at' => now()]);

        $this->actingAs($teacher)
            ->get(route('dashboard', ['room_limit' => 'all']))
            ->assertOk()
            ->assertSee($visibleRoom->code)
            ->assertSee('Hidden rooms')
            ->assertSee($hiddenRoom->code);
    }

    private function createRoom(User $teacher): QuizRoom
    {
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'title' => 'Theme Test Quiz',
            'slug' => 'theme-test-' . uniqid(),
            'status' => 'published',
        ]);

        return QuizRoom::create([
            'quiz_id' => $quiz->id,
            'teacher_id' => $teacher->id,
            'code' => strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6)),
            'status' => 'waiting',
        ]);
    }
}
