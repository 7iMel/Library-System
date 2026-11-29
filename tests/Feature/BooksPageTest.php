<?php

namespace Tests\Feature;

use Tests\TestCase;

class BooksPageTest extends TestCase
{
    public function test_books_page_lists_the_books_from_the_controller(): void
    {
        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Noli Me Tangere by Jose Rizal')
            ->assertSee('Florante at Laura by Francisco Balagtas');
    }
}
