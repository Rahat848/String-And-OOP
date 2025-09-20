<?php

class Movie {
    // TODO: Add properties as Private
    private $title;
    private $availableCopies;

    // Constructor to initialize properties
    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    // Get the movie title
    public function getTitle() {
        return $this->title;
    }

    // Get available copies
    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    // Rent a movie (decrease available copies)
    public function rentMovie() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        } else {
            echo "No copies of '{$this->title}' available to rent.\n";
            return false;
        }
    }

    // Return a movie (increase available copies)
    public function returnMovie() {
        $this->availableCopies++;
    }
}

class Customer {
    // TODO: Add properties as Private
    private $name;

    // Constructor to initialize name
    public function __construct($name) {
        $this->name = $name;
    }

    // Get customer name
    public function getName() {
        return $this->name;
    }

    // Rent a movie
    public function rentMovie(Movie $movie) {
        if ($movie->rentMovie()) {
            echo "{$this->name} rented '{$movie->getTitle()}'.\n";
        }
    }

    // Return a movie
    public function returnMovie(Movie $movie) {
        $movie->returnMovie();
        echo "{$this->name} returned '{$movie->getTitle()}'.\n";
    }
}

// Usage:

// Create 2 movies
$movie1 = new Movie("Inception", 4);
$movie2 = new Movie("Interstellar", 2);

// Create 2 customers
$customer1 = new Customer("Alice");
$customer2 = new Customer("Bob");

// Customer 1 rents Inception
$customer1->rentMovie($movie1);

// Customer 2 rents Interstellar
$customer2->rentMovie($movie2);

// Print available copies
// Note: if you run this in browser, replace "\n" with "<br>"
echo "Available Copies of '{$movie1->getTitle()}': {$movie1->getAvailableCopies()}\n";
echo "Available Copies of '{$movie2->getTitle()}': {$movie2->getAvailableCopies()}\n";

?>
