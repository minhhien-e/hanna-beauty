<?php
require_once __DIR__ . "/base/HasImage.php";
require_once __DIR__ . "/base/BaseEntity.php";
require_once __DIR__ . "/base/HasName.php";
require_once __DIR__ . "/base/HasDescription.php";

class Service extends BaseEntity
{
    use HasName, HasImage, HasDescription;

    private int $categoryId;
    private int $price;
    private array $images;
    private string $content;

    public function __construct(
        ?int $id = null,
        int $categoryId = 0,
        string $name = '',
        int $price = 0,
        string $mainImage = '',
        array $images = [],
        string $description = '',
        string $content = ''
    ) {
        parent::__construct($id);

        $this->categoryId = $categoryId;
        $this->name = $name;
        $this->price = $price;
        $this->image = $mainImage;
        $this->images = $images;
        $this->description = $description;
        $this->content = $content;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function setCategoryId(int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getMainImage(): string
    {
        return $this->image;
    }

    public function getImages(): array
    {
        return $this->images;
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
            'main_image' => $this->image,
            'images' => $this->images,
            'description' => $this->description,
            'content' => $this->content,
        ];
    }
}