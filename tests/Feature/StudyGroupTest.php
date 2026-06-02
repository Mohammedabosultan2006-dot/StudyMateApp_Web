<?php

namespace Tests\Feature;

use App\Models\StudyGroup;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_join_and_collaborate_in_group(): void
    {
        $creator = User::factory()->create(['role' => 'student']);
        $member = User::factory()->create(['role' => 'student']);

        $this->actingAs($creator)
            ->post(route('groups.store'), [
                'name' => 'مجموعة الرياضيات',
                'subject' => 'رياضيات',
                'description' => 'مراجعة أسبوعية قبل الامتحان.',
                'level' => 'سنة أولى',
                'meeting_place' => 'المكتبة',
                'max_members' => 8,
            ])
            ->assertRedirect();

        $group = StudyGroup::firstOrFail();

        $this->assertTrue($group->members()->whereKey($creator->id)->exists());

        $this->actingAs($member)
            ->post(route('groups.join', $group))
            ->assertRedirect();

        $this->assertTrue($group->members()->whereKey($member->id)->exists());

        $this->actingAs($member)
            ->post(route('sessions.store', $group), [
                'title' => 'مراجعة الفصل الأول',
                'agenda' => 'حل مسائل وتلخيص القوانين.',
                'session_date' => now()->addDay()->toDateString(),
                'session_time' => '18:30',
            ])
            ->assertRedirect();

        $this->actingAs($member)
            ->post(route('notes.store', $group), [
                'title' => 'قوانين مهمة',
                'content' => 'مراجعة قوانين التفاضل قبل الجلسة.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('study_sessions', ['title' => 'مراجعة الفصل الأول']);
        $this->assertDatabaseHas('study_notes', ['title' => 'قوانين مهمة']);
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('لوحة إدارة النظام');
    }

    public function test_group_name_must_be_unique(): void
    {
        $firstUser = User::factory()->create(['role' => 'student']);
        $secondUser = User::factory()->create(['role' => 'student']);

        $firstUser->createdStudyGroups()->create([
            'name' => 'مجموعة الفيزياء',
            'subject' => 'فيزياء',
            'max_members' => 10,
        ]);

        $this->actingAs($secondUser)
            ->from(route('groups.index'))
            ->post(route('groups.store'), [
                'name' => 'مجموعة الفيزياء',
                'subject' => 'فيزياء',
                'max_members' => 10,
            ])
            ->assertRedirect(route('groups.index'))
            ->assertSessionHasErrors('name');
    }

    public function test_group_can_keep_its_name_when_updated(): void
    {
        $creator = User::factory()->create(['role' => 'student']);
        $group = $creator->createdStudyGroups()->create([
            'name' => 'مجموعة الكيمياء',
            'subject' => 'كيمياء',
            'max_members' => 10,
        ]);

        $this->actingAs($creator)
            ->patch(route('groups.update', $group), [
                'name' => 'مجموعة الكيمياء',
                'subject' => 'كيمياء عضوية',
                'max_members' => 12,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
    }

    public function test_review_sessions_in_same_group_must_be_at_least_thirty_minutes_apart(): void
    {
        $creator = User::factory()->create(['role' => 'student']);
        $group = $creator->createdStudyGroups()->create([
            'name' => 'مجموعة الأحياء',
            'subject' => 'أحياء',
            'max_members' => 10,
        ]);
        $group->members()->attach($creator->id);

        StudySession::create([
            'study_group_id' => $group->id,
            'creator_id' => $creator->id,
            'title' => 'مراجعة أولى',
            'session_date' => now()->addDay()->toDateString(),
            'session_time' => '18:00',
        ]);

        $this->actingAs($creator)
            ->from(route('groups.show', $group))
            ->post(route('sessions.store', $group), [
                'title' => 'مراجعة ثانية',
                'session_date' => now()->addDay()->toDateString(),
                'session_time' => '18:20',
            ])
            ->assertRedirect(route('groups.show', $group))
            ->assertSessionHasErrors('session_time');
    }

    public function test_review_sessions_in_same_group_can_be_thirty_minutes_apart(): void
    {
        $creator = User::factory()->create(['role' => 'student']);
        $group = $creator->createdStudyGroups()->create([
            'name' => 'مجموعة التاريخ',
            'subject' => 'تاريخ',
            'max_members' => 10,
        ]);
        $group->members()->attach($creator->id);

        StudySession::create([
            'study_group_id' => $group->id,
            'creator_id' => $creator->id,
            'title' => 'مراجعة أولى',
            'session_date' => now()->addDay()->toDateString(),
            'session_time' => '18:00',
        ]);

        $this->actingAs($creator)
            ->post(route('sessions.store', $group), [
                'title' => 'مراجعة ثانية',
                'session_date' => now()->addDay()->toDateString(),
                'session_time' => '18:30',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('study_sessions', ['title' => 'مراجعة ثانية']);
    }
}
