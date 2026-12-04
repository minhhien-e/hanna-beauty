<?php
require_once __DIR__ . "/base/HasImage.php";
require_once __DIR__ . "/base/BaseEntity.php";
require_once __DIR__ . "/base/HasName.php";
require_once __DIR__ . "/base/HasDescription.php";
class Category extends BaseEntity
{
    use HasName, HasImage, HasDescription;

    public function __construct(
        ?int $id = null,
        string $name = '',
        string $image = '',
        ?string $description = null
    ) {
        parent::__construct($id);

        $this->name = $name;
        $this->image = $image;
        $this->description = $description ?? '';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image,
            'description' => $this->description,
        ];
    }
}