<?php
declare(strict_types=1);

namespace EduHack\Interfaces;

interface RepositoryInterface
{
    public function create(object $entity): bool;
    public function findById(string $id): ?object;
    public function findAll(): array;
    public function update(object $entity): bool;
    public function delete(string $id): bool;
}
