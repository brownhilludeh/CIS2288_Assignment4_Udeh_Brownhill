<?php
/* 
 * album.class.php
 * @author Brownhill Udeh
 * Description: Class for representing an album.
 * @since 2025-10-31
 * @version 1.0
 * @copyright 2025 Brownhill Udeh - Holland College Assignment 4
 */

class Album
{
    // Private attributes
    private $title;
    private $artist;
    private $publisher;
    private $genre;

    // Array to hold extraFields (for __set and __get)
    private $customFields = [];

    // Constructor
    public function __construct($title, $artist, $publisher, $genre)
    {
        $this->title = $title;
        $this->artist = $artist;
        $this->publisher = $publisher;
        $this->genre = $genre;
    }



    // Standard getters and setters
    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getArtist()
    {
        return $this->artist;
    }

    public function setArtist($artist)
    {
        $this->artist = $artist;
    }

    public function getPublisher()
    {
        return $this->publisher;
    }

    public function setPublisher($publisher)
    {
        $this->publisher = $publisher;
    }

    public function getGenre()
    {
        return $this->genre;
    }

    public function setGenre($genre)
    {
        $this->genre = $genre;
    }

    // Magic setter for custom fields
    public function __set($name, $value)
    {
        if (property_exists($this, $name)) {
            $this->$name = $value; // assign to declared property
        } else {
            $this->customFields[$name] = $value; // assign to my customFields
        }
    }

    // Magic getter for custom fields
    public function __get($name)
    {
        if (array_key_exists($name, $this->customFields)) {
            return $this->customFields[$name];
        }
        return null;
    }

    // Display custom fields
    public function displayCustomFields()
    {
        $output = '';
        foreach ($this->customFields as $key => $value) {
            $output .= "<strong>{$key}: </strong> {$value}<br>";
        }
        return $output;
    }

    // // Magic toString method
    // public function __toString()
    // {
    //     $output = "<strong>Album Title:</strong> {$this->title}<br>";
    //     $output .= "<strong>Artist:</strong> {$this->artist}<br>";
    //     $output .= "<strong>Publisher:</strong> {$this->publisher}<br>";
    //     $output .= "<strong>Genre:</strong> {$this->genre}<br>";

    //     foreach ($this->customFields as $key => $value) {
    //         $label = ucfirst(str_replace('_', ' ', $key));
    //         $output .= "<strong>{$label}:</strong> {$value}<br>";
    //     }

    //     return $output;
    // }

    public function __toString()
    {
        return "Album Title: {$this->title}<br>" .
            "Artist: {$this->artist}<br>" .
            "Publisher: {$this->publisher}<br>" .
            "Genre: {$this->genre}<br>" .
            $this->displayCustomFields() .
            "<hr>";
    }
}
?>