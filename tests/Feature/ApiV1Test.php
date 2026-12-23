<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_posts_support_category_search_and_hide_drafts(): void
    {
        $category = Category::factory()->create(['slug' => 'web-development']);
        $matchingPost = Post::factory()->create([
            'category_id' => $category->id,
            'title' => 'Find this API phrase',
            'slug' => 'find-this-api-phrase',
        ]);
        Post::factory()->create([
            'category_id' => $category->id,
            'title' => 'Do not match this phrase',
            'slug' => 'do-not-match-this-phrase',
        ]);
        Post::factory()->create([
            'category_id' => Category::factory()->create()->id,
            'title' => 'Find this API phrase elsewhere',
            'slug' => 'find-this-api-phrase-elsewhere',
        ]);
        $draft = Post::factory()->create([
            'category_id' => $category->id,
            'title' => 'Find this API phrase in a draft',
            'slug' => 'find-this-api-phrase-in-a-draft',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->getJson('/api/v1/posts?category=web-development&search=API%20phrase')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $matchingPost->id);

        Post::factory()->count(11)->for($category)->create();

        $this->getJson('/api/v1/posts?page=1')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.last_page', 2);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'web-development']);

        $this->getJson("/api/v1/posts/{$draft->id}")
            ->assertNotFound();
    }

    public function test_jwt_registration_login_me_refresh_and_logout_work(): void
    {
        $registration = $this->postJson('/api/v1/auth/register', [
            'name' => 'Taylor Blog',
            'email' => 'taylor@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $registration->assertCreated()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
        $token = $registration->json('access_token');

        $this->postJson('/api/v1/auth/login', [
            'email' => 'taylor@example.test',
            'password' => 'secret-password',
        ])->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'taylor@example.test');

        $refreshed = $this->withToken($token)->postJson('/api/v1/auth/refresh');
        $refreshed->assertOk()->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
        $refreshedToken = $refreshed->json('access_token');

        auth()->forgetGuards();
        $this->app->forgetScopedInstances();

        $this->withToken($refreshedToken)
            ->getJson('/api/v1/auth/me')
            ->assertOk();

        auth()->forgetGuards();
        $this->app->forgetScopedInstances();

        $this->withToken($refreshedToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        auth()->forgetGuards();
        $this->app->forgetScopedInstances();

        $this->withToken($refreshedToken)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();

        $this->postJson('/api/v1/auth/login', [
            'email' => 'taylor@example.test',
            'password' => 'incorrect-password',
        ])->assertUnauthorized();
    }

    public function test_post_routes_require_jwt_and_enforce_post_ownership(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();
        $payload = [
            'title' => 'My protected post',
            'category_id' => $category->id,
            'body' => 'A detailed post body.',
            'status' => 'published',
        ];

        $this->postJson('/api/v1/posts', $payload)
            ->assertUnauthorized();

        $created = $this->withToken($this->tokenFor($owner))
            ->postJson('/api/v1/posts', $payload);
        $created->assertCreated()
            ->assertJsonPath('data.title', 'My protected post')
            ->assertJsonPath('data.status', 'published');
        $postId = $created->json('data.id');

        $this->assertDatabaseHas('posts', [
            'id' => $postId,
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $this->withToken($this->tokenFor($otherUser))
            ->patchJson("/api/v1/posts/{$postId}", ['title' => 'Not the owner'])
            ->assertForbidden();

        $this->withToken($this->tokenFor($owner))
            ->patchJson("/api/v1/posts/{$postId}", ['title' => 'Updated title'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated title');

        $this->withToken($this->tokenFor($owner))
            ->deleteJson("/api/v1/posts/{$postId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('posts', ['id' => $postId]);
    }

    public function test_post_validation_and_comment_ownership_are_enforced(): void
    {
        $owner = User::factory()->create();
        $commenter = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();
        $ownerToken = $this->tokenFor($owner);

        $this->withToken($ownerToken)
            ->postJson('/api/v1/posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'category_id', 'body']);

        $this->withToken($this->tokenFor($commenter))
            ->postJson("/api/v1/posts/{$post->id}/comments", ['body' => 'A useful comment'])
            ->assertCreated()
            ->assertJsonPath('data.body', 'A useful comment');

        $comment = Comment::query()->where('post_id', $post->id)->firstOrFail();

        $this->withToken($this->tokenFor($otherUser))
            ->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertForbidden();

        $this->withToken($this->tokenFor($commenter))
            ->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    private function tokenFor(User $user): string
    {
        return auth('api')->login($user);
    }
}
