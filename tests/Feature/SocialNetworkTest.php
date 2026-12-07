<?php

namespace Tests\Feature;

use App\Domain\Models\Follow;
use App\Domain\Models\Post;
use App\Domain\Models\PostLike;
use App\Domain\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialNetworkTest extends TestCase
{
    use RefreshDatabase;

    public function test_follow_feed_comments_likes_and_private_messages(): void
    {
        $reader = User::factory()->create();
        $author = User::factory()->create();
        $this->actingAs($author)->post(route('posts.store'), ['content' => 'First photo'])->assertSessionHasNoErrors();
        $post = Post::firstOrFail();

        $this->actingAs($reader)->post(route('users.follow', $author))->assertRedirect();
        $page = $this->get(route('dashboard'))->assertOk()->viewData('page');
        $this->assertSame($post->id, $page['props']['posts']['data'][0]['id']);
        $this->post(route('posts.like', $post))->assertRedirect();
        $this->assertDatabaseHas('post_likes', ['post_id' => $post->id, 'user_id' => $reader->id]);
        $this->post(route('comments.store', $post), ['content' => 'Great photo'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', ['post_id' => $post->id, 'content' => 'Great photo']);
        $this->put(route('posts.update', $post), ['content' => 'Another caption'])->assertForbidden();

        $this->post(route('messages.store', $author), ['content' => 'Hi there'])->assertSessionHasNoErrors();
        $page = $this->actingAs($author)->get(route('messages.show', $reader))->assertOk()->viewData('page');
        $this->assertSame('Hi there', $page['props']['messages'][0]['content']);
        $this->assertSame(0, $page['props']['auth']['user']['unread_messages']);

        $this->post(route('posts.store'), ['content' => 'idiot'])->assertSessionHasErrors('content');
    }

    public function test_admin_edits_relationships_and_cannot_replace_a_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $first = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::create(['user_id' => $first->id, 'content' => 'Post']);
        $follow = Follow::create(['follower_id' => $first->id, 'followed_id' => $other->id]);
        $like = PostLike::create(['user_id' => $first->id, 'post_id' => $post->id]);

        $this->actingAs($admin)->get(route('admin.follows.edit', $follow))->assertOk()->assertSee('Follower');
        $this->get(route('admin.likes.edit', $like))->assertOk()->assertSee('Edit like');
        $this->put(route('admin.follows.update', $follow), [
            'follower_id' => $first->id, 'followed_id' => $first->id,
        ])->assertSessionHasErrors('followed_id');
        $this->put(route('admin.follows.update', $follow), [
            'follower_id' => $first->id, 'followed_id' => $admin->id,
        ])->assertRedirect(route('admin.follows.index'));
        $this->assertEquals($admin->id, $follow->fresh()->followed_id);
        $this->put(route('admin.likes.update', $like), [
            'user_id' => $other->id, 'post_id' => $post->id,
        ])->assertRedirect(route('admin.likes.index'));
        $this->assertEquals($other->id, $like->fresh()->user_id);

        $this->put(route('admin.users.update', $first), [
            'name' => 'Updated name', 'email' => $first->email, 'role' => 'user', 'password' => 'changed',
        ])->assertSessionHasNoErrors();
        $this->assertSame($first->password, $first->fresh()->password);
        $this->assertSame('Updated name', $first->fresh()->name);
    }

    public function test_manager_can_moderate_posts_but_cannot_manage_accounts_or_relationships(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager)->get(route('admin.posts.index'))->assertOk();
        foreach (['users', 'messages', 'follows', 'likes'] as $resource) {
            $this->get(route('admin.'.$resource.'.index'))->assertForbidden();
        }
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.posts.index'))->assertForbidden();
    }
}
