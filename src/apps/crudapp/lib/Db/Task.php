<?php
namespace OCA\CRUDApp\Db;

use OCP\AppFramework\Db\Entity;

class Task extends Entity {
    public $id;
    protected $title;
    protected $description;
    protected $created_at;

    public function __construct() {
        $this->created_at = new \DateTime();
    }

    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function setTitle($title) { $this->title = $title; }
    public function getDescription() { return $this->description; }
    public function setDescription($description) { $this->description = $description; }
    public function getCreatedAt() { return $this->created_at; }
}
