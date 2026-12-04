<?php

class Service
{
    private ?int $id;
    private int $categoryId;
    private string $name;
    private int $price;
    private string $mainImage;
    private array $images;
    private string $description;
    private string $content;

    public function __construct(
        int $id,
        int $categoryId = 0,
        string $name = '',
        int $price = 0,
        string $mainImage = '',
        array $images = [],
        string $description = '',
        string $content = ''
    ) {
        $this->id = $id;
        $this->categoryId = $categoryId;
        $this->name = $name;
        $this->price = $price;
        $this->mainImage = $mainImage;
        $this->images = $images;
        $this->description = $description;
        $this->content = $content;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function setCategoryId(int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getMainImage(): string
    {
        return $this->mainImage;
    }

    public function getImages(): array
    {
        return $this->images;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'price' => $this->price,
            'main_image' => $this->mainImage,
            'images' => $this->images,
            'description' => $this->description,
            'content' => $this->content,
        ];
    }
}
