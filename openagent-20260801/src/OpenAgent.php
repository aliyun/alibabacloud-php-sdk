<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CancelRunHeaders;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CancelRunRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CancelRunResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateAttachmentsUploadTaskRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateAttachmentsUploadTaskResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateSessionHeaders;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateSessionRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateSessionResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\DeleteSessionHeaders;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\DeleteSessionRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\DeleteSessionResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\FinishAttachmentsUploadTaskRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\FinishAttachmentsUploadTaskResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetJobWorkspaceFileUrlRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetJobWorkspaceFileUrlResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetReadonlyModeRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetReadonlyModeResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetRunRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetRunResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetSessionRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetSessionResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetWorkspaceFileUrlRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\GetWorkspaceFileUrlResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListArtifactsRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListArtifactsResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListAuthorizedJobSchedulesRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListAuthorizedJobSchedulesResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListJobScheduleArtifactsRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListJobScheduleArtifactsResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListMessagesRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListMessagesResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListSessionsRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListSessionsResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListWorkspaceFilesRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListWorkspaceFilesResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\SendMessageHeaders;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\SendMessageRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\SendMessageResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\UpdateReadonlyModeRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\UpdateReadonlyModeResponse;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\UpdateSessionHeaders;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\UpdateSessionRequest;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\UpdateSessionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class OpenAgent extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'OpenAgent';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('openagent', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
    }

    /**
     * @param string   $productId
     * @param string   $regionId
     * @param string   $endpointRule
     * @param string   $network
     * @param string   $suffix
     * @param string[] $endpointMap
     * @param string   $endpoint
     *
     * @return string
     */
    public function getEndpoint($productId, $regionId, $endpointRule, $network, $suffix, $endpointMap, $endpoint)
    {
        if (null !== $endpoint) {
            return $endpoint;
        }

        if (null !== $endpointMap && null !== @$endpointMap[$regionId]) {
            return @$endpointMap[$regionId];
        }

        return Utils::getEndpointRules($productId, $regionId, $endpointRule, $network, $suffix);
    }

    /**
     * Cancels a run.
     *
     * @remarks
     * Cancels a specified run and returns the run status after the cancellation.
     *
     * @param request - CancelRunRequest
     * @param headers - CancelRunHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelRunResponse
     *
     * @param string           $sessionId
     * @param string           $runId
     * @param CancelRunRequest $request
     * @param CancelRunHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return CancelRunResponse
     */
    public function cancelRunWithOptions($sessionId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CancelRun',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/runs/' . Url::percentEncode($runId) . '/cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a run.
     *
     * @remarks
     * Cancels a specified run and returns the run status after the cancellation.
     *
     * @param request - CancelRunRequest
     *
     * @returns CancelRunResponse
     *
     * @param string           $sessionId
     * @param string           $runId
     * @param CancelRunRequest $request
     *
     * @return CancelRunResponse
     */
    public function cancelRun($sessionId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CancelRunHeaders([]);

        return $this->cancelRunWithOptions($sessionId, $runId, $request, $headers, $runtime);
    }

    /**
     * Creates an attachment upload task for a session.
     *
     * @remarks
     * Creates an upload task for a single attachment in a specified session and returns the OSS direct form-based upload URL and signature parameters. To send a file to a session in a single request, you must sequentially perform OSS direct form-based upload, call FinishAttachmentsUploadTask, and then call SendMessage.
     * ### Attachment upload limits
     * The default configurations for session attachment uploads are as follows (the actual limits enforced by the server prevail):
     * - **Supported image formats (lowercase file name extensions without a leading dot)**: `jpg`, `jpeg`, `png`, `bmp`, and `webp`.
     * - **Supported document and compressed archive formats (lowercase file name extensions without a leading dot)**:
     *   - Text documents: `md`, `markdown`, `pdf`, `doc`, `docx`, `dot`, `dotx`, `docm`, `dotm`, `rtf`, and `odt`.
     *   - Spreadsheets: `xls`, `xlsx`, `xlsm`, `csv`, and `tsv`.
     *   - Presentations: `ppt`, `pptx`, `potx`, `pptm`, `potm`, and `ppsm`.
     *   - Compressed archives: `zip`, `tar`, `gz`, `tgz`, `bz2`, and `xz`.
     * - **Maximum size of a single file**: `100 MB` (`104,857,600` bytes).
     * - **Maximum number of attachments per session message**: A single message can contain up to **5 images** and **3 documents or compressed archive files**.
     * ### Orchestration flow for session file upload and sending
     * To send a local file to a session and trigger processing, follow these four steps in order (perform Steps 1 to 3 for each file to be sent; if you want to send multiple files in a single message, you can include them all in the `attachments` array in Step 4 after all uploads are confirmed):
     * 1. **Create an upload task (`CreateAttachmentsUploadTask`)**: Pass the `sessionId`, the original file name `sourceName`, and the lowercase file extension without a leading dot `fileExtension` to obtain the `fileId`, `workspacePath`, `uploadUrl`, `formFields`, and `expiresAt`. If the file extension is not allowed, the API directly returns HTTP `400` (`InvalidParameter.FileExtensionNotAllowed`).
     * 2. **Upload the file directly to OSS (`HTTP POST uploadUrl`)**: Before `expiresAt` expires, send a `multipart/form-data` form upload request to `uploadUrl`. You must submit all signature key-value pairs in `formFields` as form fields exactly as they are, and place them before the binary file field `file`. This request is sent directly to OSS and does not carry Alibaba Cloud OpenAPI signature headers. A successful upload returns HTTP `200` or `204`. If the maximum size of a single file is exceeded, OSS returns HTTP `400`.
     * 3. **Confirm upload completion (`FinishAttachmentsUploadTask`)**: Pass the `sessionId`, `fileId`, and the `sourceName`, `fileExtension`, and `workspacePath` that are consistent with those in Step 1 to confirm that the file has been written to the session workspace. You cannot reference the attachment in a message before completing this step.
     * 4. **Send a message with attachments (`SendMessage`)**: Pass the `fileId`, `sourceName`, `fileExtension`, `workspacePath`, and message text `content` in the `attachments` list, and consume the execution progress and results through the SSE event stream. If the number of attachments in a single message exceeds the limit, HTTP `429` `QuotaExceeded.AttachmentCount` is returned.
     * ```python
     * from pathlib import Path
     * import requests
     * def send_file_to_session(openapi_client, session_id: str, local_file_path: str, prompt: str) -> None:
     *     path = Path(local_file_path)
     *     source_name = path.name                        # Example: "report.md"
     *     file_ext = path.suffix.lstrip(".").lower()     # Example: "md" (lowercase, without a leading dot)
     *     # 1. Create a session attachment upload task (POST /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks)
     *     create_resp = openapi_client.create_attachments_upload_task(
     *         session_id=session_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *         },
     *     )
     *     upload_task = create_resp["data"]
     *     file_id = upload_task["fileId"]
     *     workspace_path = upload_task["workspacePath"]
     *     # 2. Upload the file directly to OSS via multipart/form-data before expiresAt (no OpenAPI signature headers required)
     *     # Note: All fields in formFields must be submitted as-is and placed before the file field (the default data + files order in requests satisfies this)
     *     with path.open("rb") as file_obj:
     *         oss_resp = requests.post(
     *             upload_task["uploadUrl"],
     *             data=upload_task["formFields"],
     *             files={"file": (source_name, file_obj, "application/octet-stream")},
     *             timeout=60,
     *         )
     *     if oss_resp.status_code not in (200, 204):
     *         raise RuntimeError(f"OSS form upload failed: HTTP {oss_resp.status_code}, {oss_resp.text}")
     *     # 3. Confirm attachment upload completion and write to the session workspace (PUT /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks/{fileId}/finish)
     *     openapi_client.finish_attachments_upload_task(
     *         session_id=session_id,
     *         file_id=file_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *             "workspacePath": workspace_path,
     *         },
     *     )
     *     # 4. Send a message with attachments and consume the SSE event stream (POST /openapi/v1/agent/sessions/{sessionId}/messages)
     *     sse_events = openapi_client.send_message(
     *         session_id=session_id,
     *         body={
     *             "type": "MESSAGE",
     *             "content": prompt,
     *             "attachments": [
     *                 {
     *                     "fileId": file_id,
     *                     "sourceName": source_name,
     *                     "fileExtension": file_ext,
     *                     "workspacePath": workspace_path,
     *                 }
     *             ],
     *         },
     *     )
     *     for event in sse_events:
     *         if event["type"] in ("TEXT_MESSAGE_CONTENT", "TEXT_MESSAGE_CHUNK"):
     *             print(event.get("delta", ""), end="", flush=True)
     *         elif event["type"] == "RUN_ERROR":
     *             raise RuntimeError(f"Run error: {event.get(\\"code\\")} - {event.get(\\"message\\")}")
     *         elif event["type"] == "RUN_FINISHED":
     *             # outcome.type being "success" indicates completion; if it is "interrupt", continue replying according to the interrupt protocol
     *             break
     * ```
     *
     * @param request - CreateAttachmentsUploadTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAttachmentsUploadTaskResponse
     *
     * @param string                             $sessionId
     * @param CreateAttachmentsUploadTaskRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateAttachmentsUploadTaskResponse
     */
    public function createAttachmentsUploadTaskWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fileExtension) {
            @$body['fileExtension'] = $request->fileExtension;
        }

        if (null !== $request->sourceName) {
            @$body['sourceName'] = $request->sourceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAttachmentsUploadTask',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/attachments/upload-tasks',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAttachmentsUploadTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an attachment upload task for a session.
     *
     * @remarks
     * Creates an upload task for a single attachment in a specified session and returns the OSS direct form-based upload URL and signature parameters. To send a file to a session in a single request, you must sequentially perform OSS direct form-based upload, call FinishAttachmentsUploadTask, and then call SendMessage.
     * ### Attachment upload limits
     * The default configurations for session attachment uploads are as follows (the actual limits enforced by the server prevail):
     * - **Supported image formats (lowercase file name extensions without a leading dot)**: `jpg`, `jpeg`, `png`, `bmp`, and `webp`.
     * - **Supported document and compressed archive formats (lowercase file name extensions without a leading dot)**:
     *   - Text documents: `md`, `markdown`, `pdf`, `doc`, `docx`, `dot`, `dotx`, `docm`, `dotm`, `rtf`, and `odt`.
     *   - Spreadsheets: `xls`, `xlsx`, `xlsm`, `csv`, and `tsv`.
     *   - Presentations: `ppt`, `pptx`, `potx`, `pptm`, `potm`, and `ppsm`.
     *   - Compressed archives: `zip`, `tar`, `gz`, `tgz`, `bz2`, and `xz`.
     * - **Maximum size of a single file**: `100 MB` (`104,857,600` bytes).
     * - **Maximum number of attachments per session message**: A single message can contain up to **5 images** and **3 documents or compressed archive files**.
     * ### Orchestration flow for session file upload and sending
     * To send a local file to a session and trigger processing, follow these four steps in order (perform Steps 1 to 3 for each file to be sent; if you want to send multiple files in a single message, you can include them all in the `attachments` array in Step 4 after all uploads are confirmed):
     * 1. **Create an upload task (`CreateAttachmentsUploadTask`)**: Pass the `sessionId`, the original file name `sourceName`, and the lowercase file extension without a leading dot `fileExtension` to obtain the `fileId`, `workspacePath`, `uploadUrl`, `formFields`, and `expiresAt`. If the file extension is not allowed, the API directly returns HTTP `400` (`InvalidParameter.FileExtensionNotAllowed`).
     * 2. **Upload the file directly to OSS (`HTTP POST uploadUrl`)**: Before `expiresAt` expires, send a `multipart/form-data` form upload request to `uploadUrl`. You must submit all signature key-value pairs in `formFields` as form fields exactly as they are, and place them before the binary file field `file`. This request is sent directly to OSS and does not carry Alibaba Cloud OpenAPI signature headers. A successful upload returns HTTP `200` or `204`. If the maximum size of a single file is exceeded, OSS returns HTTP `400`.
     * 3. **Confirm upload completion (`FinishAttachmentsUploadTask`)**: Pass the `sessionId`, `fileId`, and the `sourceName`, `fileExtension`, and `workspacePath` that are consistent with those in Step 1 to confirm that the file has been written to the session workspace. You cannot reference the attachment in a message before completing this step.
     * 4. **Send a message with attachments (`SendMessage`)**: Pass the `fileId`, `sourceName`, `fileExtension`, `workspacePath`, and message text `content` in the `attachments` list, and consume the execution progress and results through the SSE event stream. If the number of attachments in a single message exceeds the limit, HTTP `429` `QuotaExceeded.AttachmentCount` is returned.
     * ```python
     * from pathlib import Path
     * import requests
     * def send_file_to_session(openapi_client, session_id: str, local_file_path: str, prompt: str) -> None:
     *     path = Path(local_file_path)
     *     source_name = path.name                        # Example: "report.md"
     *     file_ext = path.suffix.lstrip(".").lower()     # Example: "md" (lowercase, without a leading dot)
     *     # 1. Create a session attachment upload task (POST /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks)
     *     create_resp = openapi_client.create_attachments_upload_task(
     *         session_id=session_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *         },
     *     )
     *     upload_task = create_resp["data"]
     *     file_id = upload_task["fileId"]
     *     workspace_path = upload_task["workspacePath"]
     *     # 2. Upload the file directly to OSS via multipart/form-data before expiresAt (no OpenAPI signature headers required)
     *     # Note: All fields in formFields must be submitted as-is and placed before the file field (the default data + files order in requests satisfies this)
     *     with path.open("rb") as file_obj:
     *         oss_resp = requests.post(
     *             upload_task["uploadUrl"],
     *             data=upload_task["formFields"],
     *             files={"file": (source_name, file_obj, "application/octet-stream")},
     *             timeout=60,
     *         )
     *     if oss_resp.status_code not in (200, 204):
     *         raise RuntimeError(f"OSS form upload failed: HTTP {oss_resp.status_code}, {oss_resp.text}")
     *     # 3. Confirm attachment upload completion and write to the session workspace (PUT /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks/{fileId}/finish)
     *     openapi_client.finish_attachments_upload_task(
     *         session_id=session_id,
     *         file_id=file_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *             "workspacePath": workspace_path,
     *         },
     *     )
     *     # 4. Send a message with attachments and consume the SSE event stream (POST /openapi/v1/agent/sessions/{sessionId}/messages)
     *     sse_events = openapi_client.send_message(
     *         session_id=session_id,
     *         body={
     *             "type": "MESSAGE",
     *             "content": prompt,
     *             "attachments": [
     *                 {
     *                     "fileId": file_id,
     *                     "sourceName": source_name,
     *                     "fileExtension": file_ext,
     *                     "workspacePath": workspace_path,
     *                 }
     *             ],
     *         },
     *     )
     *     for event in sse_events:
     *         if event["type"] in ("TEXT_MESSAGE_CONTENT", "TEXT_MESSAGE_CHUNK"):
     *             print(event.get("delta", ""), end="", flush=True)
     *         elif event["type"] == "RUN_ERROR":
     *             raise RuntimeError(f"Run error: {event.get(\\"code\\")} - {event.get(\\"message\\")}")
     *         elif event["type"] == "RUN_FINISHED":
     *             # outcome.type being "success" indicates completion; if it is "interrupt", continue replying according to the interrupt protocol
     *             break
     * ```
     *
     * @param request - CreateAttachmentsUploadTaskRequest
     *
     * @returns CreateAttachmentsUploadTaskResponse
     *
     * @param string                             $sessionId
     * @param CreateAttachmentsUploadTaskRequest $request
     *
     * @return CreateAttachmentsUploadTaskResponse
     */
    public function createAttachmentsUploadTask($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAttachmentsUploadTaskWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Creates a session.
     *
     * @remarks
     * Creates a session and returns the session information. Use the returned sessionId for subsequent operations such as sending messages, querying records, and updating the session.
     *
     * @param request - CreateSessionRequest
     * @param headers - CreateSessionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     * @param CreateSessionHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateSessionResponse
     */
    public function createSessionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSession',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a session.
     *
     * @remarks
     * Creates a session and returns the session information. Use the returned sessionId for subsequent operations such as sending messages, querying records, and updating the session.
     *
     * @param request - CreateSessionRequest
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     *
     * @return CreateSessionResponse
     */
    public function createSession($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateSessionHeaders([]);

        return $this->createSessionWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a session.
     *
     * @remarks
     * Deletes a specified session. Returns a 404 Session.NotFound error if the session does not exist or has been deleted.
     *
     * @param request - DeleteSessionRequest
     * @param headers - DeleteSessionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSessionResponse
     *
     * @param string               $sessionId
     * @param DeleteSessionRequest $request
     * @param DeleteSessionHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteSessionResponse
     */
    public function deleteSessionWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteSession',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a session.
     *
     * @remarks
     * Deletes a specified session. Returns a 404 Session.NotFound error if the session does not exist or has been deleted.
     *
     * @param request - DeleteSessionRequest
     *
     * @returns DeleteSessionResponse
     *
     * @param string               $sessionId
     * @param DeleteSessionRequest $request
     *
     * @return DeleteSessionResponse
     */
    public function deleteSession($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteSessionHeaders([]);

        return $this->deleteSessionWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Completes a session attachment upload task.
     *
     * @remarks
     * Confirms that a single attachment for a specified session has been uploaded to Object Storage Service (OSS) and written to the session workspace. To send a file to a session, you must complete CreateAttachmentsUploadTask, OSS form-based direct upload, and SendMessage in sequence.
     * ### Attachment upload limits
     * The default configurations for session attachment uploads are as follows. The actual limits are subject to the effective server-side configuration.
     * - **Supported image formats (lowercase extensions without a leading dot)**: `jpg`, `jpeg`, `png`, `bmp`, and `webp`.
     * - **Supported document and compressed archive formats (lowercase extensions without a leading dot)**:
     *   - Text documents: `md`, `markdown`, `pdf`, `doc`, `docx`, `dot`, `dotx`, `docm`, `dotm`, `rtf`, and `odt`.
     *   - Spreadsheet data: `xls`, `xlsx`, `xlsm`, `csv`, and `tsv`.
     *   - Presentations: `ppt`, `pptx`, `potx`, `pptm`, `potm`, and `ppsm`.
     *   - Compressed archives: `zip`, `tar`, `gz`, `tgz`, `bz2`, and `xz`.
     * - **Maximum size of a single file**: `100 MB` (`104,857,600` bytes).
     * - **Maximum number of attachments per session message**: A single message can contain up to **5 images** and **3 documents or compressed archive files**.
     * ### Orchestration flow for session file upload and sending
     * To send a local file to a session and trigger processing, follow these four steps in order. Perform Steps 1 to 3 for each file to be sent. If you want to send multiple files in a single message, you can include all confirmed files in the `attachments` array in Step 4.
     * 1. **Create an upload task (`CreateAttachmentsUploadTask`)**: Pass the `sessionId`, the original file name `sourceName`, and the lowercase file extension without a leading dot `fileExtension` to obtain the `fileId`, `workspacePath`, `uploadUrl`, `formFields`, and `expiresAt`. If the file extension is not allowed, the API operation directly returns HTTP `400` (`InvalidParameter.FileExtensionNotAllowed`).
     * 2. **Upload the file directly to OSS (`HTTP POST uploadUrl`)**: Before `expiresAt` expires, send a `multipart/form-data` form upload request to `uploadUrl`. You must submit all signature key-value pairs in `formFields` as form fields exactly as they are, and place them before the binary file field `file`. This request is sent directly to OSS and does not carry Alibaba Cloud OpenAPI signature headers. A successful upload returns HTTP `200` or `204`. If the maximum size of a single file is exceeded, OSS returns HTTP `400`.
     * 3. **Confirm upload completion (`FinishAttachmentsUploadTask`)**: Pass the `sessionId`, `fileId`, and the `sourceName`, `fileExtension`, and `workspacePath` that are consistent with those in Step 1 to confirm that the file has been written to the session workspace. You cannot reference the attachment in a message before completing this step.
     * 4. **Send a message with attachments (`SendMessage`)**: Pass the `fileId`, `sourceName`, `fileExtension`, `workspacePath`, and message text `content` in the `attachments` list, and consume the execution progress and results through the Server-Sent Events (SSE) event stream. If the number of attachments in a single message exceeds the limit, HTTP `429` `QuotaExceeded.AttachmentCount` is returned.
     * ```python
     * from pathlib import Path
     * import requests
     * def send_file_to_session(openapi_client, session_id: str, local_file_path: str, prompt: str) -> None:
     *     path = Path(local_file_path)
     *     source_name = path.name                        # Example: "report.md"
     *     file_ext = path.suffix.lstrip(".").lower()     # Example: "md" (lowercase, without a leading dot)
     *     # 1. Create a session attachment upload task (POST /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks)
     *     create_resp = openapi_client.create_attachments_upload_task(
     *         session_id=session_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *         },
     *     )
     *     upload_task = create_resp["data"]
     *     file_id = upload_task["fileId"]
     *     workspace_path = upload_task["workspacePath"]
     *     # 2. Upload the file directly to OSS via multipart/form-data before expiresAt (no OpenAPI signature headers required)
     *     # Note: All fields in formFields must be submitted exactly as they are and placed before the file field (the default data + files order in requests meets this requirement)
     *     with path.open("rb") as file_obj:
     *         oss_resp = requests.post(
     *             upload_task["uploadUrl"],
     *             data=upload_task["formFields"],
     *             files={"file": (source_name, file_obj, "application/octet-stream")},
     *             timeout=60,
     *         )
     *     if oss_resp.status_code not in (200, 204):
     *         raise RuntimeError(f"OSS form upload failed: HTTP {oss_resp.status_code}, {oss_resp.text}")
     *     # 3. Confirm that the attachment upload is complete and written to the session workspace (PUT /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks/{fileId}/finish)
     *     openapi_client.finish_attachments_upload_task(
     *         session_id=session_id,
     *         file_id=file_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *             "workspacePath": workspace_path,
     *         },
     *     )
     *     # 4. Send a message with attachments and consume the SSE event stream (POST /openapi/v1/agent/sessions/{sessionId}/messages)
     *     sse_events = openapi_client.send_message(
     *         session_id=session_id,
     *         body={
     *             "type": "MESSAGE",
     *             "content": prompt,
     *             "attachments": [
     *                 {
     *                     "fileId": file_id,
     *                     "sourceName": source_name,
     *                     "fileExtension": file_ext,
     *                     "workspacePath": workspace_path,
     *                 }
     *             ],
     *         },
     *     )
     *     for event in sse_events:
     *         if event["type"] in ("TEXT_MESSAGE_CONTENT", "TEXT_MESSAGE_CHUNK"):
     *             print(event.get("delta", ""), end="", flush=True)
     *         elif event["type"] == "RUN_ERROR":
     *             raise RuntimeError(f"Execution error: {event.get(\\"code\\")} - {event.get(\\"message\\")}")
     *         elif event["type"] == "RUN_FINISHED":
     *             # If outcome.type is "success", the execution is complete. If it is "interrupt", continue replying according to the interrupt protocol.
     *             break
     * ```
     *
     * @param request - FinishAttachmentsUploadTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FinishAttachmentsUploadTaskResponse
     *
     * @param string                             $sessionId
     * @param string                             $fileId
     * @param FinishAttachmentsUploadTaskRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return FinishAttachmentsUploadTaskResponse
     */
    public function finishAttachmentsUploadTaskWithOptions($sessionId, $fileId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fileExtension) {
            @$body['fileExtension'] = $request->fileExtension;
        }

        if (null !== $request->sourceName) {
            @$body['sourceName'] = $request->sourceName;
        }

        if (null !== $request->workspacePath) {
            @$body['workspacePath'] = $request->workspacePath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FinishAttachmentsUploadTask',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/attachments/upload-tasks/' . Url::percentEncode($fileId) . '/finish',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FinishAttachmentsUploadTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Completes a session attachment upload task.
     *
     * @remarks
     * Confirms that a single attachment for a specified session has been uploaded to Object Storage Service (OSS) and written to the session workspace. To send a file to a session, you must complete CreateAttachmentsUploadTask, OSS form-based direct upload, and SendMessage in sequence.
     * ### Attachment upload limits
     * The default configurations for session attachment uploads are as follows. The actual limits are subject to the effective server-side configuration.
     * - **Supported image formats (lowercase extensions without a leading dot)**: `jpg`, `jpeg`, `png`, `bmp`, and `webp`.
     * - **Supported document and compressed archive formats (lowercase extensions without a leading dot)**:
     *   - Text documents: `md`, `markdown`, `pdf`, `doc`, `docx`, `dot`, `dotx`, `docm`, `dotm`, `rtf`, and `odt`.
     *   - Spreadsheet data: `xls`, `xlsx`, `xlsm`, `csv`, and `tsv`.
     *   - Presentations: `ppt`, `pptx`, `potx`, `pptm`, `potm`, and `ppsm`.
     *   - Compressed archives: `zip`, `tar`, `gz`, `tgz`, `bz2`, and `xz`.
     * - **Maximum size of a single file**: `100 MB` (`104,857,600` bytes).
     * - **Maximum number of attachments per session message**: A single message can contain up to **5 images** and **3 documents or compressed archive files**.
     * ### Orchestration flow for session file upload and sending
     * To send a local file to a session and trigger processing, follow these four steps in order. Perform Steps 1 to 3 for each file to be sent. If you want to send multiple files in a single message, you can include all confirmed files in the `attachments` array in Step 4.
     * 1. **Create an upload task (`CreateAttachmentsUploadTask`)**: Pass the `sessionId`, the original file name `sourceName`, and the lowercase file extension without a leading dot `fileExtension` to obtain the `fileId`, `workspacePath`, `uploadUrl`, `formFields`, and `expiresAt`. If the file extension is not allowed, the API operation directly returns HTTP `400` (`InvalidParameter.FileExtensionNotAllowed`).
     * 2. **Upload the file directly to OSS (`HTTP POST uploadUrl`)**: Before `expiresAt` expires, send a `multipart/form-data` form upload request to `uploadUrl`. You must submit all signature key-value pairs in `formFields` as form fields exactly as they are, and place them before the binary file field `file`. This request is sent directly to OSS and does not carry Alibaba Cloud OpenAPI signature headers. A successful upload returns HTTP `200` or `204`. If the maximum size of a single file is exceeded, OSS returns HTTP `400`.
     * 3. **Confirm upload completion (`FinishAttachmentsUploadTask`)**: Pass the `sessionId`, `fileId`, and the `sourceName`, `fileExtension`, and `workspacePath` that are consistent with those in Step 1 to confirm that the file has been written to the session workspace. You cannot reference the attachment in a message before completing this step.
     * 4. **Send a message with attachments (`SendMessage`)**: Pass the `fileId`, `sourceName`, `fileExtension`, `workspacePath`, and message text `content` in the `attachments` list, and consume the execution progress and results through the Server-Sent Events (SSE) event stream. If the number of attachments in a single message exceeds the limit, HTTP `429` `QuotaExceeded.AttachmentCount` is returned.
     * ```python
     * from pathlib import Path
     * import requests
     * def send_file_to_session(openapi_client, session_id: str, local_file_path: str, prompt: str) -> None:
     *     path = Path(local_file_path)
     *     source_name = path.name                        # Example: "report.md"
     *     file_ext = path.suffix.lstrip(".").lower()     # Example: "md" (lowercase, without a leading dot)
     *     # 1. Create a session attachment upload task (POST /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks)
     *     create_resp = openapi_client.create_attachments_upload_task(
     *         session_id=session_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *         },
     *     )
     *     upload_task = create_resp["data"]
     *     file_id = upload_task["fileId"]
     *     workspace_path = upload_task["workspacePath"]
     *     # 2. Upload the file directly to OSS via multipart/form-data before expiresAt (no OpenAPI signature headers required)
     *     # Note: All fields in formFields must be submitted exactly as they are and placed before the file field (the default data + files order in requests meets this requirement)
     *     with path.open("rb") as file_obj:
     *         oss_resp = requests.post(
     *             upload_task["uploadUrl"],
     *             data=upload_task["formFields"],
     *             files={"file": (source_name, file_obj, "application/octet-stream")},
     *             timeout=60,
     *         )
     *     if oss_resp.status_code not in (200, 204):
     *         raise RuntimeError(f"OSS form upload failed: HTTP {oss_resp.status_code}, {oss_resp.text}")
     *     # 3. Confirm that the attachment upload is complete and written to the session workspace (PUT /openapi/v1/agent/sessions/{sessionId}/attachments/upload-tasks/{fileId}/finish)
     *     openapi_client.finish_attachments_upload_task(
     *         session_id=session_id,
     *         file_id=file_id,
     *         body={
     *             "sourceName": source_name,
     *             "fileExtension": file_ext,
     *             "workspacePath": workspace_path,
     *         },
     *     )
     *     # 4. Send a message with attachments and consume the SSE event stream (POST /openapi/v1/agent/sessions/{sessionId}/messages)
     *     sse_events = openapi_client.send_message(
     *         session_id=session_id,
     *         body={
     *             "type": "MESSAGE",
     *             "content": prompt,
     *             "attachments": [
     *                 {
     *                     "fileId": file_id,
     *                     "sourceName": source_name,
     *                     "fileExtension": file_ext,
     *                     "workspacePath": workspace_path,
     *                 }
     *             ],
     *         },
     *     )
     *     for event in sse_events:
     *         if event["type"] in ("TEXT_MESSAGE_CONTENT", "TEXT_MESSAGE_CHUNK"):
     *             print(event.get("delta", ""), end="", flush=True)
     *         elif event["type"] == "RUN_ERROR":
     *             raise RuntimeError(f"Execution error: {event.get(\\"code\\")} - {event.get(\\"message\\")}")
     *         elif event["type"] == "RUN_FINISHED":
     *             # If outcome.type is "success", the execution is complete. If it is "interrupt", continue replying according to the interrupt protocol.
     *             break
     * ```
     *
     * @param request - FinishAttachmentsUploadTaskRequest
     *
     * @returns FinishAttachmentsUploadTaskResponse
     *
     * @param string                             $sessionId
     * @param string                             $fileId
     * @param FinishAttachmentsUploadTaskRequest $request
     *
     * @return FinishAttachmentsUploadTaskResponse
     */
    public function finishAttachmentsUploadTask($sessionId, $fileId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->finishAttachmentsUploadTaskWithOptions($sessionId, $fileId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the download link for a scheduled job artifact.
     *
     * @remarks
     * Retrieves a temporary HTTPS download link for a specified scheduled job artifact. You can first query scheduled jobs and their artifact information by calling ListAuthorizedJobSchedules and ListJobScheduleArtifacts, and then call this operation to obtain the temporary download link. The link is valid until the time specified by expiresAt.
     *
     * @param request - GetJobWorkspaceFileUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobWorkspaceFileUrlResponse
     *
     * @param string                        $jobScheduleId
     * @param string                        $jobExecutionId
     * @param GetJobWorkspaceFileUrlRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetJobWorkspaceFileUrlResponse
     */
    public function getJobWorkspaceFileUrlWithOptions($jobScheduleId, $jobExecutionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->path) {
            @$query['path'] = $request->path;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobWorkspaceFileUrl',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/job-schedules/' . Url::percentEncode($jobScheduleId) . '/executions/' . Url::percentEncode($jobExecutionId) . '/workspace/files/download-url',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobWorkspaceFileUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download link for a scheduled job artifact.
     *
     * @remarks
     * Retrieves a temporary HTTPS download link for a specified scheduled job artifact. You can first query scheduled jobs and their artifact information by calling ListAuthorizedJobSchedules and ListJobScheduleArtifacts, and then call this operation to obtain the temporary download link. The link is valid until the time specified by expiresAt.
     *
     * @param request - GetJobWorkspaceFileUrlRequest
     *
     * @returns GetJobWorkspaceFileUrlResponse
     *
     * @param string                        $jobScheduleId
     * @param string                        $jobExecutionId
     * @param GetJobWorkspaceFileUrlRequest $request
     *
     * @return GetJobWorkspaceFileUrlResponse
     */
    public function getJobWorkspaceFileUrl($jobScheduleId, $jobExecutionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobWorkspaceFileUrlWithOptions($jobScheduleId, $jobExecutionId, $request, $headers, $runtime);
    }

    /**
     * Queries the read-only mode.
     *
     * @remarks
     * Queries the read-only mode switch for the current account. The switch is enabled by default if not configured.
     *
     * @param request - GetReadonlyModeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetReadonlyModeResponse
     *
     * @param GetReadonlyModeRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetReadonlyModeResponse
     */
    public function getReadonlyModeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetReadonlyMode',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/user/configs/readonly',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetReadonlyModeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the read-only mode.
     *
     * @remarks
     * Queries the read-only mode switch for the current account. The switch is enabled by default if not configured.
     *
     * @param request - GetReadonlyModeRequest
     *
     * @returns GetReadonlyModeResponse
     *
     * @param GetReadonlyModeRequest $request
     *
     * @return GetReadonlyModeResponse
     */
    public function getReadonlyMode($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getReadonlyModeWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a run.
     *
     * @remarks
     * Queries the status and interrupt information of a specified run.
     *
     * @param request - GetRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRunResponse
     *
     * @param string         $sessionId
     * @param string         $runId
     * @param GetRunRequest  $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRunResponse
     */
    public function getRunWithOptions($sessionId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRun',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/runs/' . Url::percentEncode($runId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a run.
     *
     * @remarks
     * Queries the status and interrupt information of a specified run.
     *
     * @param request - GetRunRequest
     *
     * @returns GetRunResponse
     *
     * @param string        $sessionId
     * @param string        $runId
     * @param GetRunRequest $request
     *
     * @return GetRunResponse
     */
    public function getRun($sessionId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRunWithOptions($sessionId, $runId, $request, $headers, $runtime);
    }

    /**
     * Queries a session.
     *
     * @remarks
     * Queries the title, status, pinning information, and the ID and status of the most recent run of a specified session.
     *
     * @param request - GetSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionResponse
     *
     * @param string            $sessionId
     * @param GetSessionRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetSessionResponse
     */
    public function getSessionWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSession',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a session.
     *
     * @remarks
     * Queries the title, status, pinning information, and the ID and status of the most recent run of a specified session.
     *
     * @param request - GetSessionRequest
     *
     * @returns GetSessionResponse
     *
     * @param string            $sessionId
     * @param GetSessionRequest $request
     *
     * @return GetSessionResponse
     */
    public function getSession($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSessionWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the download link for a session workspace file.
     *
     * @remarks
     * Retrieves a temporary HTTPS download link for a specified session workspace file. The path is obtained from the file paths returned by ListWorkspaceFiles, and the link is valid until the time specified by expiresAt.
     *
     * @param request - GetWorkspaceFileUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceFileUrlResponse
     *
     * @param string                     $sessionId
     * @param GetWorkspaceFileUrlRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetWorkspaceFileUrlResponse
     */
    public function getWorkspaceFileUrlWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->path) {
            @$query['path'] = $request->path;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceFileUrl',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/workspace/files/download-url',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceFileUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download link for a session workspace file.
     *
     * @remarks
     * Retrieves a temporary HTTPS download link for a specified session workspace file. The path is obtained from the file paths returned by ListWorkspaceFiles, and the link is valid until the time specified by expiresAt.
     *
     * @param request - GetWorkspaceFileUrlRequest
     *
     * @returns GetWorkspaceFileUrlResponse
     *
     * @param string                     $sessionId
     * @param GetWorkspaceFileUrlRequest $request
     *
     * @return GetWorkspaceFileUrlResponse
     */
    public function getWorkspaceFileUrl($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceFileUrlWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Lists session artifacts.
     *
     * @remarks
     * Performs a paging query on the list of artifact files generated in regular sessions associated with the current identity. Supports filtering by file type and file name substring. Results are sorted in descending order by file modification time. After obtaining the sessionId and path of a returned entry, you can call GetWorkspaceFileUrl to obtain a temporary download URL.
     *
     * @param request - ListArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListArtifactsResponse
     *
     * @param ListArtifactsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListArtifactsResponse
     */
    public function listArtifactsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileTypes) {
            @$query['fileTypes'] = $request->fileTypes;
        }

        if (null !== $request->keyword) {
            @$query['keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListArtifacts',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists session artifacts.
     *
     * @remarks
     * Performs a paging query on the list of artifact files generated in regular sessions associated with the current identity. Supports filtering by file type and file name substring. Results are sorted in descending order by file modification time. After obtaining the sessionId and path of a returned entry, you can call GetWorkspaceFileUrl to obtain a temporary download URL.
     *
     * @param request - ListArtifactsRequest
     *
     * @returns ListArtifactsResponse
     *
     * @param ListArtifactsRequest $request
     *
     * @return ListArtifactsResponse
     */
    public function listArtifacts($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listArtifactsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the scheduled tasks with artifact permissions.
     *
     * @remarks
     * Performs a paging query of the scheduled nodes for which the current identity has the artifact viewing permission (openagent:ListJobScheduleArtifacts) and that contain at least one valid artifact record. The list includes both enabled and disabled nodes. After you obtain the jobScheduleId, you can invoke ListJobScheduleArtifacts to query the artifact files of the scheduled node.
     *
     * @param request - ListAuthorizedJobSchedulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizedJobSchedulesResponse
     *
     * @param ListAuthorizedJobSchedulesRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ListAuthorizedJobSchedulesResponse
     */
    public function listAuthorizedJobSchedulesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizedJobSchedules',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/authorized-job-schedules',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAuthorizedJobSchedulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the scheduled tasks with artifact permissions.
     *
     * @remarks
     * Performs a paging query of the scheduled nodes for which the current identity has the artifact viewing permission (openagent:ListJobScheduleArtifacts) and that contain at least one valid artifact record. The list includes both enabled and disabled nodes. After you obtain the jobScheduleId, you can invoke ListJobScheduleArtifacts to query the artifact files of the scheduled node.
     *
     * @param request - ListAuthorizedJobSchedulesRequest
     *
     * @returns ListAuthorizedJobSchedulesResponse
     *
     * @param ListAuthorizedJobSchedulesRequest $request
     *
     * @return ListAuthorizedJobSchedulesResponse
     */
    public function listAuthorizedJobSchedules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAuthorizedJobSchedulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the artifacts of a scheduled task.
     *
     * @remarks
     * Performs a paging query for the list of artifact files generated across all executions of the specified scheduled task. Supports filtering by file category and literal substring of the file name. The results are sorted in descending order by file modification time. You can call ListAuthorizedJobSchedules to obtain a jobScheduleId with artifact viewing permissions, and then pass it to this operation to query the artifact details under the task.
     *
     * @param request - ListJobScheduleArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobScheduleArtifactsResponse
     *
     * @param string                          $jobScheduleId
     * @param ListJobScheduleArtifactsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListJobScheduleArtifactsResponse
     */
    public function listJobScheduleArtifactsWithOptions($jobScheduleId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileTypes) {
            @$query['fileTypes'] = $request->fileTypes;
        }

        if (null !== $request->keyword) {
            @$query['keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobScheduleArtifacts',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/job-schedules/' . Url::percentEncode($jobScheduleId) . '/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobScheduleArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the artifacts of a scheduled task.
     *
     * @remarks
     * Performs a paging query for the list of artifact files generated across all executions of the specified scheduled task. Supports filtering by file category and literal substring of the file name. The results are sorted in descending order by file modification time. You can call ListAuthorizedJobSchedules to obtain a jobScheduleId with artifact viewing permissions, and then pass it to this operation to query the artifact details under the task.
     *
     * @param request - ListJobScheduleArtifactsRequest
     *
     * @returns ListJobScheduleArtifactsResponse
     *
     * @param string                          $jobScheduleId
     * @param ListJobScheduleArtifactsRequest $request
     *
     * @return ListJobScheduleArtifactsResponse
     */
    public function listJobScheduleArtifacts($jobScheduleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobScheduleArtifactsWithOptions($jobScheduleId, $request, $headers, $runtime);
    }

    /**
     * Lists messages.
     *
     * @remarks
     * Performs a paged query on the message timeline of a specified session. Use the returned nextToken for paging to retrieve the next page.
     *
     * @param request - ListMessagesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMessagesResponse
     *
     * @param string              $sessionId
     * @param ListMessagesRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListMessagesResponse
     */
    public function listMessagesWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->runId) {
            @$query['runId'] = $request->runId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMessages',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/messages',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists messages.
     *
     * @remarks
     * Performs a paged query on the message timeline of a specified session. Use the returned nextToken for paging to retrieve the next page.
     *
     * @param request - ListMessagesRequest
     *
     * @returns ListMessagesResponse
     *
     * @param string              $sessionId
     * @param ListMessagesRequest $request
     *
     * @return ListMessagesResponse
     */
    public function listMessages($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMessagesWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Lists the sessions.
     *
     * @remarks
     * Performs a paged query for the list of sessions accessible to the identity used to invoke the API. Use the returned nextToken to retrieve the next page.
     *
     * @param request - ListSessionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSessionsResponse
     *
     * @param ListSessionsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListSessionsResponse
     */
    public function listSessionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSessions',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the sessions.
     *
     * @remarks
     * Performs a paged query for the list of sessions accessible to the identity used to invoke the API. Use the returned nextToken to retrieve the next page.
     *
     * @param request - ListSessionsRequest
     *
     * @returns ListSessionsResponse
     *
     * @param ListSessionsRequest $request
     *
     * @return ListSessionsResponse
     */
    public function listSessions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSessionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists files in a session workspace.
     *
     * @remarks
     * Lists files in a specified session workspace by using a paged query. Supports paging and filtering by path prefix or file type. After obtaining the file path, you can invoke GetWorkspaceFileUrl to obtain a temporary download URL.
     *
     * @param request - ListWorkspaceFilesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceFilesResponse
     *
     * @param string                    $sessionId
     * @param ListWorkspaceFilesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListWorkspaceFilesResponse
     */
    public function listWorkspaceFilesWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaceFiles',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/workspace/files',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists files in a session workspace.
     *
     * @remarks
     * Lists files in a specified session workspace by using a paged query. Supports paging and filtering by path prefix or file type. After obtaining the file path, you can invoke GetWorkspaceFileUrl to obtain a temporary download URL.
     *
     * @param request - ListWorkspaceFilesRequest
     *
     * @returns ListWorkspaceFilesResponse
     *
     * @param string                    $sessionId
     * @param ListWorkspaceFilesRequest $request
     *
     * @return ListWorkspaceFilesResponse
     */
    public function listWorkspaceFiles($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspaceFilesWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Sends a message.
     *
     * @remarks
     * Sends a message to a specified session, submits interrupt handling results, or reconnects to a specified run. Returns the run progress and results through a Server-Sent Events (SSE) stream.
     *
     * @param request - SendMessageRequest
     * @param headers - SendMessageHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendMessageResponse
     *
     * @param string             $sessionId
     * @param SendMessageRequest $request
     * @param SendMessageHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return SendMessageResponse
     */
    public function sendMessageWithSSE($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attachments) {
            @$body['attachments'] = $request->attachments;
        }

        if (null !== $request->commands) {
            @$body['commands'] = $request->commands;
        }

        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        if (null !== $request->modelId) {
            @$body['modelId'] = $request->modelId;
        }

        if (null !== $request->resume) {
            @$body['resume'] = $request->resume;
        }

        if (null !== $request->runId) {
            @$body['runId'] = $request->runId;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendMessage',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/messages',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield SendMessageResponse::fromMap([
                    'statusCode' => $resp->statusCode,
                    'headers' => $resp->headers,
                    'id' => $resp->event->id,
                    'event' => $resp->event->event,
                    'body' => $data,
                ]);
            }
        }
    }

    /**
     * Sends a message.
     *
     * @remarks
     * Sends a message to a specified session, submits interrupt handling results, or reconnects to a specified run. Returns the run progress and results through a Server-Sent Events (SSE) stream.
     *
     * @param request - SendMessageRequest
     * @param headers - SendMessageHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendMessageResponse
     *
     * @param string             $sessionId
     * @param SendMessageRequest $request
     * @param SendMessageHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return SendMessageResponse
     */
    public function sendMessageWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attachments) {
            @$body['attachments'] = $request->attachments;
        }

        if (null !== $request->commands) {
            @$body['commands'] = $request->commands;
        }

        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        if (null !== $request->modelId) {
            @$body['modelId'] = $request->modelId;
        }

        if (null !== $request->resume) {
            @$body['resume'] = $request->resume;
        }

        if (null !== $request->runId) {
            @$body['runId'] = $request->runId;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendMessage',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '/messages',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return SendMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a message.
     *
     * @remarks
     * Sends a message to a specified session, submits interrupt handling results, or reconnects to a specified run. Returns the run progress and results through a Server-Sent Events (SSE) stream.
     *
     * @param request - SendMessageRequest
     *
     * @returns SendMessageResponse
     *
     * @param string             $sessionId
     * @param SendMessageRequest $request
     *
     * @return SendMessageResponse
     */
    public function sendMessage($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new SendMessageHeaders([]);

        return $this->sendMessageWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Updates the read-only mode.
     *
     * @remarks
     * Enables or disables read-only mode for the current account.
     *
     * @param request - UpdateReadonlyModeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateReadonlyModeResponse
     *
     * @param UpdateReadonlyModeRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateReadonlyModeResponse
     */
    public function updateReadonlyModeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->value) {
            @$body['value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateReadonlyMode',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/user/configs/readonly',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateReadonlyModeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the read-only mode.
     *
     * @remarks
     * Enables or disables read-only mode for the current account.
     *
     * @param request - UpdateReadonlyModeRequest
     *
     * @returns UpdateReadonlyModeResponse
     *
     * @param UpdateReadonlyModeRequest $request
     *
     * @return UpdateReadonlyModeResponse
     */
    public function updateReadonlyMode($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateReadonlyModeWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates the title or pinned status of a specified session. Specify at least one of the title and pinned fields. Fields that are not passed remain unchanged.
     *
     * @param request - UpdateSessionRequest
     * @param headers - UpdateSessionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSessionResponse
     *
     * @param string               $sessionId
     * @param UpdateSessionRequest $request
     * @param UpdateSessionHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateSessionResponse
     */
    public function updateSessionWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->pinned) {
            @$body['pinned'] = $request->pinned;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xOpenAgentIdempotencyKey) {
            @$realHeaders['X-OpenAgent-Idempotency-Key'] = '' . $headers->xOpenAgentIdempotencyKey;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSession',
            'version' => '2026-08-01',
            'protocol' => 'HTTPS',
            'pathname' => '/openapi/v1/agent/sessions/' . Url::percentEncode($sessionId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates the title or pinned status of a specified session. Specify at least one of the title and pinned fields. Fields that are not passed remain unchanged.
     *
     * @param request - UpdateSessionRequest
     *
     * @returns UpdateSessionResponse
     *
     * @param string               $sessionId
     * @param UpdateSessionRequest $request
     *
     * @return UpdateSessionResponse
     */
    public function updateSession($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateSessionHeaders([]);

        return $this->updateSessionWithOptions($sessionId, $request, $headers, $runtime);
    }
}
