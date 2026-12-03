<?php

use App\Models\Camera;
use App\Models\Servizio;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the homepage displays active rooms from the database', function () {
    Camera::factory()->create(['nome' => 'Camera visibile', 'slug' => 'camera-del-granaio', 'attiva' => true]);
    Camera::factory()->create(['nome' => 'Camera nascosta', 'attiva' => false]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Camera visibile')
        ->assertSee('storage/images/bnb_granary_room.webp')
        ->assertDontSee('Camera nascosta')
        ->assertDontSee('<span>Ritmi liberi</span>', false);
});

test('room filters are combined and services are loaded from the database', function () {
    Camera::factory()->create([
        'nome' => 'Camera adatta',
        'capienza_max' => 4,
        'adatta_famiglie' => true,
        'caratteristiche' => 'Balcone panoramico, Bagno privato',
    ]);
    Camera::factory()->create([
        'nome' => 'Camera piccola',
        'capienza_max' => 2,
        'adatta_famiglie' => true,
        'caratteristiche' => 'Balcone',
    ]);
    Camera::factory()->create([
        'nome' => 'Camera interna',
        'capienza_max' => 4,
        'adatta_famiglie' => true,
        'caratteristiche' => 'Bagno privato',
    ]);
    Servizio::factory()->create(['nome' => 'Servizio dal database', 'incluso' => false, 'costo_extra' => 12.50]);

    $this->get(route('camere', ['ospiti' => '3-4', 'caratteristica' => 'esterno']))
        ->assertOk()
        ->assertSee('Camera adatta')
        ->assertDontSee('Camera piccola')
        ->assertDontSee('Camera interna')
        ->assertSee('Balcone panoramico')
        ->assertSee('Servizio dal database')
        ->assertSee('12,50');
});

test('the two guest filter excludes rooms with insufficient capacity', function () {
    Camera::factory()->create(['nome' => 'Camera singola', 'capienza_max' => 1]);
    Camera::factory()->create(['nome' => 'Camera doppia', 'capienza_max' => 2]);

    $this->get(route('home', ['ospiti' => '2']))
        ->assertOk()
        ->assertSee('Camera doppia')
        ->assertDontSee('Camera singola');
});

test('family and large group filters return matching rooms or the empty state', function () {
    Camera::factory()->create(['nome' => 'Camera famiglia', 'capienza_max' => 4, 'adatta_famiglie' => true]);
    Camera::factory()->create(['nome' => 'Camera coppia', 'capienza_max' => 2, 'adatta_famiglie' => false]);

    $this->get(route('camere', ['caratteristica' => 'famiglie']))
        ->assertOk()
        ->assertSee('Camera famiglia')
        ->assertDontSee('Camera coppia');

    $this->get(route('home', ['ospiti' => '5plus']))
        ->assertOk()
        ->assertSee('Nessuna camera corrisponde a questo filtro')
        ->assertDontSee('Camera famiglia');
});

test('invalid room filters are rejected', function () {
    $this->from(route('camere'))
        ->get(route('camere', ['ospiti' => 'invalid']))
        ->assertRedirect(route('camere'))
        ->assertSessionHasErrors('ospiti');
});

test('the contact page renders one chat interface and does not offer a simulated contact submission', function () {
    $this->get(route('contatti'))
        ->assertOk()
        ->assertSee('Il modulo di contatto non è ancora disponibile')
        ->assertSee('<fieldset disabled>', false)
        ->assertSee('id="f-log"', false)
        ->assertDontSee('id="franco"', false);
});
