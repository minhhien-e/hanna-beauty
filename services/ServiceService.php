<?php

require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../utils/FileUtils.php';

class ServiceService
{
    private ServiceRepository $serviceRepository;

    public function __construct(ServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    public function getAllServices(): array
    {
        return $this->serviceRepository->findAll();
    }

    public function getService(string $serviceName): ?Service
    {
        if ($serviceName !== '') {
            $service = $this->serviceRepository->findByName($serviceName);
            if ($service !== null) {
                return $service;
            }
        }
        return null;
    }

    public function getRelatedServices(string $serviceName, int $limit = 4): array
    {
        $current = $this->getService($serviceName);
        if (!$current) {
            return [];
        }

        $related = $this->serviceRepository->findRelated(
            $current->getCategoryId(),
            (int) $current->getId(),
            $limit
        );

        if (!empty($related)) {
            return $related;
        }

        return array_slice($this->serviceRepository->findAll(), 0, $limit);
    }

    public function create(array $data, array $mainImageFile, ?array $galleryFiles = null): ?Service
    {
        $mainUploaded = FileUtils::uploadFiles($mainImageFile);
        $mainImagePath = $mainUploaded[0] ?? '';

        $galleryPaths = [];
        if ($galleryFiles !== null && isset($galleryFiles['name']) && is_array($galleryFiles['name'])) {
            $total = count($galleryFiles['name']);
            for ($i = 0; $i < $total; $i++) {
                $singleFile = [
                    'name' => $galleryFiles['name'][$i],
                    'type' => $galleryFiles['type'][$i],
                    'tmp_name' => $galleryFiles['tmp_name'][$i],
                    'error' => $galleryFiles['error'][$i],
                    'size' => $galleryFiles['size'][$i],
                ];
                $uploaded = FileUtils::uploadFiles($singleFile);
                if (!empty($uploaded[0])) {
                    $galleryPaths[] = $uploaded[0];
                }
            }
        }

        return $this->serviceRepository->create(
            (int) ($data['category_id'] ?? 0),
            (string) ($data['name'] ?? ''),
            (int) ($data['price'] ?? 0),
            $mainImagePath,
            $galleryPaths,
            (string) ($data['description'] ?? ''),
            (string) ($data['content'] ?? '')
        );
    }

    public function deleteService(int $id): bool
    {
        return $this->serviceRepository->delete($id);
    }
}
