<?php

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    Filament::setCurrentPanel('admin');
});

it('redirects guests to the admin login page', function () {
    $this->get(route('filament.admin.resources.categories.index'))
        ->assertRedirect(route('filament.admin.auth.login'));
});

it('creates a category from the admin form', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateCategory::class)
        ->fillForm([
            'name' => 'Implementos Agrícolas',
            'description' => 'Equipamentos para o campo.',
        ])
        ->call('create')
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseHas(Category::class, [
        'name' => 'Implementos Agrícolas',
        'description' => 'Equipamentos para o campo.',
    ]);
});

it('updates a category from the admin form', function () {
    $this->actingAs(User::factory()->create());
    $category = Category::query()->create([
        'name' => 'Implementos',
        'description' => null,
    ]);

    Livewire::test(EditCategory::class, ['record' => $category->getKey()])
        ->fillForm([
            'name' => 'Implementos Agrícolas',
            'description' => 'Equipamentos para o campo.',
        ])
        ->call('save')
        ->assertNotified();

    assertDatabaseHas(Category::class, [
        'id' => $category->getKey(),
        'name' => 'Implementos Agrícolas',
        'description' => 'Equipamentos para o campo.',
    ]);
});

it('deletes a category that has no products', function () {
    $this->actingAs(User::factory()->create());
    $category = Category::query()->create([
        'name' => 'Temporária',
    ]);

    Livewire::test(EditCategory::class, ['record' => $category->getKey()])
        ->callAction(DeleteAction::class)
        ->assertNotified()
        ->assertRedirect();

    assertDatabaseMissing(Category::class, [
        'id' => $category->getKey(),
    ]);
});

it('prevents deleting a category that has products', function () {
    $this->actingAs(User::factory()->create());
    $category = Category::query()->create([
        'name' => 'Implementos',
    ]);
    Product::query()->create([
        'name' => 'Grade aradora',
        'price' => 1000,
        'stock' => 1,
        'category_id' => $category->getKey(),
    ]);

    Livewire::test(ListCategories::class)
        ->assertTableActionDisabled('delete', $category);

    Livewire::test(EditCategory::class, ['record' => $category->getKey()])
        ->assertActionDisabled(DeleteAction::class);

    assertDatabaseHas(Category::class, [
        'id' => $category->getKey(),
    ]);
});
