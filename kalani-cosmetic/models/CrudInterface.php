<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Interface CRUD — kontrak yang wajib diimplementasi semua model
 */

namespace KalaniCosmetic\Models;

/**
 * Interface CrudInterface
 * Mendefinisikan 5 operasi dasar CRUD untuk semua model.
 */
interface CrudInterface
{
    /** Ambil semua data @return array */
    public function getAll(): array;

    /** Ambil data by ID @param int $id @return array|false */
    public function getById(int $id): array|false;

    /** Simpan data baru @param array $data @return bool */
    public function create(array $data): bool;

    /** Update data @param int $id @param array $data @return bool */
    public function update(int $id, array $data): bool;

    /** Hapus data @param int $id @return bool */
    public function delete(int $id): bool;
}
