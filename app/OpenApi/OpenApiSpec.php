<?php

namespace App\OpenApi;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Task API",
 *     description="API REST para gerenciamento de tarefas internas."
 * )
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Servidor local"
 * )
 */
class OpenApiSpec
{
}

/**
 * @OA\Schema(
 *     schema="Task",
 *     required={"id","title","description","completed","created_at","updated_at"},
 *     @OA\Property(property="id", type="integer", format="int64", example=1),
 *     @OA\Property(property="title", type="string", example="Finish report"),
 *     @OA\Property(property="description", type="string", example="Complete the Q4 report and send to management"),
 *     @OA\Property(property="completed", type="boolean", example=false),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2026-01-19T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2026-01-19T12:00:00Z")
 * )
 */
class TaskSchema
{
}

/**
 * @OA\Schema(
 *     schema="TaskCreate",
 *     required={"title","description"},
 *     @OA\Property(property="title", type="string", example="Plan sprint backlog"),
 *     @OA\Property(property="description", type="string", example="Groom tickets for the next sprint"),
 *     @OA\Property(property="completed", type="boolean", example=false)
 * )
 */
class TaskCreateSchema
{
}

/**
 * @OA\Schema(
 *     schema="TaskUpdate",
 *     @OA\Property(property="title", type="string", example="Update sprint backlog"),
 *     @OA\Property(property="description", type="string", example="Adjust stories after refinement"),
 *     @OA\Property(property="completed", type="boolean", example=true)
 * )
 */
class TaskUpdateSchema
{
}
