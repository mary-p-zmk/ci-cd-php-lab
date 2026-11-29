<?php

declare(strict_types=1);

namespace App\Tasks;

class Category
{
    public function __construct(
        private array $books,
        private int $categoryId,
        private string $name
    ) {}

    public function addBook(Book $book): void
    {
        $this->books[] = $book;
    }

    public function deleteBook(int $bookId): bool
    {
        foreach ($this->books as $index => $book) {
            if ($book->getId() === $bookId) {
                unset($this->books[$index]);

                return true;
            }
        }

        return false;
    }

    public function searchBook(string $title): ?Book
    {
        foreach ($this->books as $book) {
            if (mb_stripos($book->getDetails(), $title) !== false) {
                return $book;
            }
        }

        return null;
    }

    public function getBooks(): array
    {
        return $this->books;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
