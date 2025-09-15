<?php

namespace OCA\CRUDApp\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\DataResponse;
use OCP\IRequest;

class ApiController extends Controller {
    public function __construct(string $appName, IRequest $request) {
        parent::__construct($appName, $request);
    }

    /**
     * @NoAdminRequired
     */
    public function getAll(): DataResponse {
        return new DataResponse(['status' => 'ok', 'message' => 'Tasks loaded']);
    }

    /**
     * @NoAdminRequired
     */
    public function get(int $id): DataResponse {
        return new DataResponse(['status' => 'ok', 'taskId' => $id]);
    }

    /**
     * @NoAdminRequired
     */
    public function create(): DataResponse {
        return new DataResponse(['status' => 'ok', 'message' => 'Task created']);
    }

    /**
     * @NoAdminRequired
     */
    public function update(int $id): DataResponse {
        return new DataResponse(['status' => 'ok', 'message' => "Task {$id} updated"]);
    }

    /**
     * @NoAdminRequired
     */
    public function delete(int $id): DataResponse {
        return new DataResponse(['status' => 'ok', 'message' => "Task {$id} deleted"]);
    }
}
