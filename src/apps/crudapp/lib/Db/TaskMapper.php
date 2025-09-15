<?php

namespace OCA\CRUDApp\Db;

use OCP\AppFramework\Db\QBMapper;
use OCP\IDBConnection;

class TaskMapper extends QBMapper {

    public function __construct(IDBConnection $db) {
        parent::__construct($db, 'tasks', Task::class);
    }

    /**
     * Lấy tất cả task
     * @return Task[]
     */
    public function findAll(): array {
        $qb = $this->db->getQueryBuilder();
        $qb->select('*')->from('tasks');
        return $this->findEntities($qb);
    }

    public function findById(int $id): ?Task {
        $qb = $this->db->getQueryBuilder();
        $qb->select('*')
           ->from('tasks')
           ->where($qb->expr()->eq('id', $qb->createNamedParameter($id)));
        return $this->findEntity($qb);
    }

    /**
     * Thêm task mới
     */
    public function addTask(Task $task): Task {
        $qb = $this->db->getQueryBuilder();
        $qb->insert('tasks')
            ->setValue('title', $qb->createNamedParameter($task->getTitle()))
            ->setValue('description', $qb->createNamedParameter($task->getDescription()))
            ->setValue('created_at', $qb->createNamedParameter((new \DateTime())->format('Y-m-d H:i:s')));

        $qb->executeStatement();

        // Lấy id mới insert
        /** @var \Doctrine\DBAL\Connection $conn */
        $conn = $this->db;
        $id = (int)$conn->lastInsertId();
        $task->setId($id);

        return $task;
    }

    /**
     * Update task
     */
    public function updateTask(Task $task): Task {
        $qb = $this->db->getQueryBuilder();
        $qb->update('tasks')
            ->set('title', $qb->createNamedParameter($task->getTitle()))
            ->set('description', $qb->createNamedParameter($task->getDescription()))
            ->where($qb->expr()->eq('id', $qb->createNamedParameter($task->getId())));

        $qb->executeStatement();
        return $task;
    }

    /**
     * Xóa task
     */
    public function deleteTask(int $id): void {
        $qb = $this->db->getQueryBuilder();
        $qb->delete('tasks')
            ->where($qb->expr()->eq('id', $qb->createNamedParameter($id)));

        $qb->executeStatement();
    }
}
