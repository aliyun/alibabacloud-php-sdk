<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterCatalogRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterCatalogResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterDatabaseRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterDatabaseResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterPartitionStorageRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterPartitionStorageResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterReceiverRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterReceiverResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareReceiversRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareReceiversResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareResourcesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareResourcesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterShareResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableSchemaRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableSchemaResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableStorageRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\AlterTableStorageResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\BatchGrantPermissionsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\BatchGrantPermissionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\BatchRevokePermissionsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\BatchRevokePermissionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateCatalogRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateCatalogResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateDatabaseRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateDatabaseResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateReceiverRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateReceiverResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateRoleRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateRoleResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateShareRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateShareResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateTableRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\CreateTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DeleteRoleRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DeleteRoleResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DropCatalogResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DropDatabaseResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DropReceiverResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DropShareResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\DropTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetAccessControlSettingsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetAccessControlSettingsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogByIdResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogKmsGrantsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogKmsGrantsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogSummaryRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogSummaryResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogSummaryTrendRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogSummaryTrendResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetCatalogTokenResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetDatabaseResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetDatabaseSummaryRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetDatabaseSummaryResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetIcebergNamespaceResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetIcebergTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetQueryRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetQueryResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetReceiverResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetRegionStatusResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetRoleRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetRoleResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetShareResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableCompactionResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableSnapshotResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableSummaryRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableSummaryResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableTokenRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetTableTokenResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetUserRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetUserResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GetVpcConfigResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GrantRoleToUsersRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\GrantRoleToUsersResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListCatalogsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListCatalogsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListDatabaseDetailsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListDatabaseDetailsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListDatabasesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListDatabasesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListFunctionsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListFunctionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergNamespaceDetailsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergNamespaceDetailsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergSnapshotsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergSnapshotsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergTableDetailsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListIcebergTableDetailsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionsByNamesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionsByNamesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionSummariesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPartitionSummariesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPermissionsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListPermissionsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListProvidedSharesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListProvidedSharesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListReceivedSharesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListReceivedSharesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListReceiversRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListReceiversResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListRolesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListRolesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListRoleUsersRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListRoleUsersResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListShareReceiversRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListShareReceiversResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListShareResourcesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListShareResourcesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListSnapshotsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListSnapshotsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListTableDetailsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListTableDetailsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListTablesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListTablesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListUserRolesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListUserRolesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListUsersRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListUsersResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListViewDetailsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListViewDetailsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListViewsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\ListViewsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RefreshPartitionStorageRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RefreshPartitionStorageResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RefreshTableStorageRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RefreshTableStorageResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RefreshUserSyncResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RevokeRoleFromUsersRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RevokeRoleFromUsersResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RollbackTableRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\RollbackTableResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\SubmitQueryRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\SubmitQueryResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\SubscribeResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateAccessControlSettingsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateAccessControlSettingsResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateRoleRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateRoleResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateRoleUsersRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateRoleUsersResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateVpcConfigRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\UpdateVpcConfigResponse;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\VerifyCatalogKmsRequest;
use AlibabaCloud\SDK\DlfNext\V20250310\Models\VerifyCatalogKmsResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class DlfNext extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'DlfNext';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dlfnext', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Updates the data catalog.
     *
     * @param request - AlterCatalogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterCatalogResponse
     *
     * @param string              $catalog
     * @param AlterCatalogRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return AlterCatalogResponse
     */
    public function alterCatalogWithOptions($catalog, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->removals) {
            @$body['removals'] = $request->removals;
        }

        if (null !== $request->updates) {
            @$body['updates'] = $request->updates;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterCatalog',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AlterCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the data catalog.
     *
     * @param request - AlterCatalogRequest
     *
     * @returns AlterCatalogResponse
     *
     * @param string              $catalog
     * @param AlterCatalogRequest $request
     *
     * @return AlterCatalogResponse
     */
    public function alterCatalog($catalog, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterCatalogWithOptions($catalog, $request, $headers, $runtime);
    }

    /**
     * Updates a database.
     *
     * @param request - AlterDatabaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterDatabaseResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param AlterDatabaseRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return AlterDatabaseResponse
     */
    public function alterDatabaseWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->removals) {
            @$body['removals'] = $request->removals;
        }

        if (null !== $request->updates) {
            @$body['updates'] = $request->updates;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterDatabase',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AlterDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a database.
     *
     * @param request - AlterDatabaseRequest
     *
     * @returns AlterDatabaseResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param AlterDatabaseRequest $request
     *
     * @return AlterDatabaseResponse
     */
    public function alterDatabase($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterDatabaseWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Transitions the storage class of a specified partition or restores the partition.
     *
     * @remarks
     * Performs an asynchronous commit for a restore (TO_RESTORE) or storage class transform (TO_STANDARD, TO_IA, TO_ARCHIVE, or TO_COLD_ARCHIVE) action for a specified registered partition.
     * For automatic transitions between hot and cold partitions, configure lifecycle rules in the console to automatically execute them. This operation is primarily used to manually restore cold archive or archive partitions on demand before reading, or to occasionally adjust the storage class of a single partition.
     * If a partition was transitioned to archive or cold archive less than 2 days ago and requires early restoration, invoke RefreshPartitionStorage to confirm that archiving is complete (storageRefreshStatus is CONFIRMED) before initiating the restore.
     *
     * @param request - AlterPartitionStorageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterPartitionStorageResponse
     *
     * @param string                       $catalogId
     * @param string                       $database
     * @param string                       $table
     * @param AlterPartitionStorageRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return AlterPartitionStorageResponse
     */
    public function alterPartitionStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->partitionName) {
            @$body['partitionName'] = $request->partitionName;
        }

        if (null !== $request->storageAction) {
            @$body['storageAction'] = $request->storageAction;
        }

        if (null !== $request->storageActionParams) {
            @$body['storageActionParams'] = $request->storageActionParams;
        }

        if (null !== $request->storageClass) {
            @$body['storageClass'] = $request->storageClass;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterPartitionStorage',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/partitions/storage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterPartitionStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Transitions the storage class of a specified partition or restores the partition.
     *
     * @remarks
     * Performs an asynchronous commit for a restore (TO_RESTORE) or storage class transform (TO_STANDARD, TO_IA, TO_ARCHIVE, or TO_COLD_ARCHIVE) action for a specified registered partition.
     * For automatic transitions between hot and cold partitions, configure lifecycle rules in the console to automatically execute them. This operation is primarily used to manually restore cold archive or archive partitions on demand before reading, or to occasionally adjust the storage class of a single partition.
     * If a partition was transitioned to archive or cold archive less than 2 days ago and requires early restoration, invoke RefreshPartitionStorage to confirm that archiving is complete (storageRefreshStatus is CONFIRMED) before initiating the restore.
     *
     * @param request - AlterPartitionStorageRequest
     *
     * @returns AlterPartitionStorageResponse
     *
     * @param string                       $catalogId
     * @param string                       $database
     * @param string                       $table
     * @param AlterPartitionStorageRequest $request
     *
     * @return AlterPartitionStorageResponse
     */
    public function alterPartitionStorage($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterPartitionStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Updates a receiver.
     *
     * @param request - AlterReceiverRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterReceiverResponse
     *
     * @param string               $receiver
     * @param AlterReceiverRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return AlterReceiverResponse
     */
    public function alterReceiverWithOptions($receiver, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->receiverName) {
            @$body['receiverName'] = $request->receiverName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterReceiver',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/receivers/' . Url::percentEncode($receiver) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterReceiverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a receiver.
     *
     * @param request - AlterReceiverRequest
     *
     * @returns AlterReceiverResponse
     *
     * @param string               $receiver
     * @param AlterReceiverRequest $request
     *
     * @return AlterReceiverResponse
     */
    public function alterReceiver($receiver, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterReceiverWithOptions($receiver, $request, $headers, $runtime);
    }

    /**
     * Updates a share.
     *
     * @param request - AlterShareRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterShareResponse
     *
     * @param string            $share
     * @param AlterShareRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return AlterShareResponse
     */
    public function alterShareWithOptions($share, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->enableWrite) {
            @$body['enableWrite'] = $request->enableWrite;
        }

        if (null !== $request->shareName) {
            @$body['shareName'] = $request->shareName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterShare',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a share.
     *
     * @param request - AlterShareRequest
     *
     * @returns AlterShareResponse
     *
     * @param string            $share
     * @param AlterShareRequest $request
     *
     * @return AlterShareResponse
     */
    public function alterShare($share, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterShareWithOptions($share, $request, $headers, $runtime);
    }

    /**
     * Updates the receivers in a share.
     *
     * @param request - AlterShareReceiversRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterShareReceiversResponse
     *
     * @param string                     $share
     * @param AlterShareReceiversRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return AlterShareReceiversResponse
     */
    public function alterShareReceiversWithOptions($share, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->addedReceivers) {
            @$body['addedReceivers'] = $request->addedReceivers;
        }

        if (null !== $request->removedReceivers) {
            @$body['removedReceivers'] = $request->removedReceivers;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterShareReceivers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '/receivers',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterShareReceiversResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the receivers in a share.
     *
     * @param request - AlterShareReceiversRequest
     *
     * @returns AlterShareReceiversResponse
     *
     * @param string                     $share
     * @param AlterShareReceiversRequest $request
     *
     * @return AlterShareReceiversResponse
     */
    public function alterShareReceivers($share, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterShareReceiversWithOptions($share, $request, $headers, $runtime);
    }

    /**
     * Modifies shared resources.
     *
     * @param request - AlterShareResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterShareResourcesResponse
     *
     * @param string                     $share
     * @param AlterShareResourcesRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return AlterShareResourcesResponse
     */
    public function alterShareResourcesWithOptions($share, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->catalogId) {
            @$body['catalogId'] = $request->catalogId;
        }

        if (null !== $request->shareResourceList) {
            @$body['shareResourceList'] = $request->shareResourceList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterShareResources',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '/resources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterShareResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies shared resources.
     *
     * @param request - AlterShareResourcesRequest
     *
     * @returns AlterShareResourcesResponse
     *
     * @param string                     $share
     * @param AlterShareResourcesRequest $request
     *
     * @return AlterShareResourcesResponse
     */
    public function alterShareResources($share, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterShareResourcesWithOptions($share, $request, $headers, $runtime);
    }

    /**
     * Updates table information in the data lake by name.
     *
     * @param request - AlterTableRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterTableResponse
     *
     * @param string            $catalogId
     * @param string            $database
     * @param string            $table
     * @param AlterTableRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return AlterTableResponse
     */
    public function alterTableWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->changes) {
            @$body['changes'] = $request->changes;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates table information in the data lake by name.
     *
     * @param request - AlterTableRequest
     *
     * @returns AlterTableResponse
     *
     * @param string            $catalogId
     * @param string            $database
     * @param string            $table
     * @param AlterTableRequest $request
     *
     * @return AlterTableResponse
     */
    public function alterTable($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterTableWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Changes the table schema.
     *
     * @param request - AlterTableSchemaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterTableSchemaResponse
     *
     * @param string                  $catalogId
     * @param string                  $database
     * @param string                  $table
     * @param AlterTableSchemaRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return AlterTableSchemaResponse
     */
    public function alterTableSchemaWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->schema) {
            @$body['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterTableSchema',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/schema',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterTableSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the table schema.
     *
     * @param request - AlterTableSchemaRequest
     *
     * @returns AlterTableSchemaResponse
     *
     * @param string                  $catalogId
     * @param string                  $database
     * @param string                  $table
     * @param AlterTableSchemaRequest $request
     *
     * @return AlterTableSchemaResponse
     */
    public function alterTableSchema($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterTableSchemaWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Converts the storage class of a specified non-partitioned table or restores the table.
     *
     * @remarks
     * Submits a restore or storage class conversion action for a non-partitioned table. Valid actions include TO_RESTORE, TO_STANDARD, TO_IA, TO_ARCHIVE, and TO_COLD_ARCHIVE. If the table was converted to Archive or Cold Archive less than 2 days ago and needs to be restored in advance, call RefreshTableStorage to confirm that the archiving is complete (storageRefreshStatus is CONFIRMED) before initiating the restore.
     *
     * @param request - AlterTableStorageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlterTableStorageResponse
     *
     * @param string                   $catalogId
     * @param string                   $database
     * @param string                   $table
     * @param AlterTableStorageRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return AlterTableStorageResponse
     */
    public function alterTableStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->storageAction) {
            @$body['storageAction'] = $request->storageAction;
        }

        if (null !== $request->storageActionParams) {
            @$body['storageActionParams'] = $request->storageActionParams;
        }

        if (null !== $request->storageClass) {
            @$body['storageClass'] = $request->storageClass;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AlterTableStorage',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/storage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AlterTableStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts the storage class of a specified non-partitioned table or restores the table.
     *
     * @remarks
     * Submits a restore or storage class conversion action for a non-partitioned table. Valid actions include TO_RESTORE, TO_STANDARD, TO_IA, TO_ARCHIVE, and TO_COLD_ARCHIVE. If the table was converted to Archive or Cold Archive less than 2 days ago and needs to be restored in advance, call RefreshTableStorage to confirm that the archiving is complete (storageRefreshStatus is CONFIRMED) before initiating the restore.
     *
     * @param request - AlterTableStorageRequest
     *
     * @returns AlterTableStorageResponse
     *
     * @param string                   $catalogId
     * @param string                   $database
     * @param string                   $table
     * @param AlterTableStorageRequest $request
     *
     * @return AlterTableStorageResponse
     */
    public function alterTableStorage($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->alterTableStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Grants permissions in batches.
     *
     * @param request - BatchGrantPermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchGrantPermissionsResponse
     *
     * @param string                       $catalogId
     * @param BatchGrantPermissionsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return BatchGrantPermissionsResponse
     */
    public function batchGrantPermissionsWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->permissions) {
            @$body['permissions'] = $request->permissions;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchGrantPermissions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/permissions/' . Url::percentEncode($catalogId) . '/batchgrant',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return BatchGrantPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants permissions in batches.
     *
     * @param request - BatchGrantPermissionsRequest
     *
     * @returns BatchGrantPermissionsResponse
     *
     * @param string                       $catalogId
     * @param BatchGrantPermissionsRequest $request
     *
     * @return BatchGrantPermissionsResponse
     */
    public function batchGrantPermissions($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->batchGrantPermissionsWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Revokes authorizations in batches.
     *
     * @param request - BatchRevokePermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchRevokePermissionsResponse
     *
     * @param string                        $catalogId
     * @param BatchRevokePermissionsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return BatchRevokePermissionsResponse
     */
    public function batchRevokePermissionsWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->permissions) {
            @$body['permissions'] = $request->permissions;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchRevokePermissions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/permissions/' . Url::percentEncode($catalogId) . '/batchrevoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return BatchRevokePermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes authorizations in batches.
     *
     * @param request - BatchRevokePermissionsRequest
     *
     * @returns BatchRevokePermissionsResponse
     *
     * @param string                        $catalogId
     * @param BatchRevokePermissionsRequest $request
     *
     * @return BatchRevokePermissionsResponse
     */
    public function batchRevokePermissions($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->batchRevokePermissionsWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Creates a data catalog.
     *
     * @param request - CreateCatalogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCatalogResponse
     *
     * @param CreateCatalogRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateCatalogResponse
     */
    public function createCatalogWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->isShared) {
            @$body['isShared'] = $request->isShared;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->options) {
            @$body['options'] = $request->options;
        }

        if (null !== $request->shareId) {
            @$body['shareId'] = $request->shareId;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCatalog',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data catalog.
     *
     * @param request - CreateCatalogRequest
     *
     * @returns CreateCatalogResponse
     *
     * @param CreateCatalogRequest $request
     *
     * @return CreateCatalogResponse
     */
    public function createCatalog($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCatalogWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDatabaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatabaseResponse
     *
     * @param string                $catalogId
     * @param CreateDatabaseRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateDatabaseResponse
     */
    public function createDatabaseWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->options) {
            @$body['options'] = $request->options;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatabase',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDatabaseRequest
     *
     * @returns CreateDatabaseResponse
     *
     * @param string                $catalogId
     * @param CreateDatabaseRequest $request
     *
     * @return CreateDatabaseResponse
     */
    public function createDatabase($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatabaseWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Creates a recipient.
     *
     * @param request - CreateReceiverRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateReceiverResponse
     *
     * @param CreateReceiverRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateReceiverResponse
     */
    public function createReceiverWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->receiverName) {
            @$body['receiverName'] = $request->receiverName;
        }

        if (null !== $request->receiverTenantId) {
            @$body['receiverTenantId'] = $request->receiverTenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateReceiver',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/receivers',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateReceiverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a recipient.
     *
     * @param request - CreateReceiverRequest
     *
     * @returns CreateReceiverResponse
     *
     * @param CreateReceiverRequest $request
     *
     * @return CreateReceiverResponse
     */
    public function createReceiver($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createReceiverWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a role.
     *
     * @param request - CreateRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRoleResponse
     *
     * @param CreateRoleRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateRoleResponse
     */
    public function createRoleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->roleName) {
            @$body['roleName'] = $request->roleName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateRole',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a role.
     *
     * @param request - CreateRoleRequest
     *
     * @returns CreateRoleResponse
     *
     * @param CreateRoleRequest $request
     *
     * @return CreateRoleResponse
     */
    public function createRole($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRoleWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a share.
     *
     * @param request - CreateShareRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateShareResponse
     *
     * @param CreateShareRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateShareResponse
     */
    public function createShareWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->enableWrite) {
            @$body['enableWrite'] = $request->enableWrite;
        }

        if (null !== $request->shareName) {
            @$body['shareName'] = $request->shareName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateShare',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a share.
     *
     * @param request - CreateShareRequest
     *
     * @returns CreateShareResponse
     *
     * @param CreateShareRequest $request
     *
     * @return CreateShareResponse
     */
    public function createShare($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createShareWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a data table in a data lake.
     *
     * @param request - CreateTableRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTableResponse
     *
     * @param string             $catalogId
     * @param string             $database
     * @param CreateTableRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateTableResponse
     */
    public function createTableWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->identifier) {
            @$body['identifier'] = $request->identifier;
        }

        if (null !== $request->schema) {
            @$body['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data table in a data lake.
     *
     * @param request - CreateTableRequest
     *
     * @returns CreateTableResponse
     *
     * @param string             $catalogId
     * @param string             $database
     * @param CreateTableRequest $request
     *
     * @return CreateTableResponse
     */
    public function createTable($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTableWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Deletes a role.
     *
     * @param request - DeleteRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRoleResponse
     *
     * @param DeleteRoleRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteRoleResponse
     */
    public function deleteRoleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->rolePrincipal) {
            @$query['rolePrincipal'] = $request->rolePrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRole',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a role.
     *
     * @param request - DeleteRoleRequest
     *
     * @returns DeleteRoleResponse
     *
     * @param DeleteRoleRequest $request
     *
     * @return DeleteRoleResponse
     */
    public function deleteRole($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRoleWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the regions where DLF is activated.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/service/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the regions where DLF is activated.
     *
     * @returns DescribeRegionsResponse
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeRegionsWithOptions($headers, $runtime);
    }

    /**
     * Deletes a data lake data catalog. The deletion fails unless the following conditions are met: all tables and self-managed databases in the catalog are deleted, and at least 24 hours have passed since the databases and tables were deleted.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DropCatalogResponse
     *
     * @param string         $catalog
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DropCatalogResponse
     */
    public function dropCatalogWithOptions($catalog, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DropCatalog',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DropCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a data lake data catalog. The deletion fails unless the following conditions are met: all tables and self-managed databases in the catalog are deleted, and at least 24 hours have passed since the databases and tables were deleted.
     *
     * @returns DropCatalogResponse
     *
     * @param string $catalog
     *
     * @return DropCatalogResponse
     */
    public function dropCatalog($catalog)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->dropCatalogWithOptions($catalog, $headers, $runtime);
    }

    /**
     * Deletes a database in a data lake.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DropDatabaseResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DropDatabaseResponse
     */
    public function dropDatabaseWithOptions($catalogId, $database, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DropDatabase',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DropDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a database in a data lake.
     *
     * @returns DropDatabaseResponse
     *
     * @param string $catalogId
     * @param string $database
     *
     * @return DropDatabaseResponse
     */
    public function dropDatabase($catalogId, $database)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->dropDatabaseWithOptions($catalogId, $database, $headers, $runtime);
    }

    /**
     * Deletes a recipient.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DropReceiverResponse
     *
     * @param string         $receiver
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DropReceiverResponse
     */
    public function dropReceiverWithOptions($receiver, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DropReceiver',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/receivers/' . Url::percentEncode($receiver) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DropReceiverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a recipient.
     *
     * @returns DropReceiverResponse
     *
     * @param string $receiver
     *
     * @return DropReceiverResponse
     */
    public function dropReceiver($receiver)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->dropReceiverWithOptions($receiver, $headers, $runtime);
    }

    /**
     * Deletes a share.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DropShareResponse
     *
     * @param string         $share
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DropShareResponse
     */
    public function dropShareWithOptions($share, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DropShare',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DropShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a share.
     *
     * @returns DropShareResponse
     *
     * @param string $share
     *
     * @return DropShareResponse
     */
    public function dropShare($share)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->dropShareWithOptions($share, $headers, $runtime);
    }

    /**
     * Deletes a table in a data lake.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DropTableResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string         $table
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DropTableResponse
     */
    public function dropTableWithOptions($catalogId, $database, $table, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DropTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DropTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a table in a data lake.
     *
     * @returns DropTableResponse
     *
     * @param string $catalogId
     * @param string $database
     * @param string $table
     *
     * @return DropTableResponse
     */
    public function dropTable($catalogId, $database, $table)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->dropTableWithOptions($catalogId, $database, $table, $headers, $runtime);
    }

    /**
     * Retrieves the tenant access control settings.
     *
     * @param request - GetAccessControlSettingsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAccessControlSettingsResponse
     *
     * @param GetAccessControlSettingsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAccessControlSettingsResponse
     */
    public function getAccessControlSettingsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAccessControlSettings',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/access-control-settings',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAccessControlSettingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the tenant access control settings.
     *
     * @param request - GetAccessControlSettingsRequest
     *
     * @returns GetAccessControlSettingsResponse
     *
     * @param GetAccessControlSettingsRequest $request
     *
     * @return GetAccessControlSettingsResponse
     */
    public function getAccessControlSettings($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAccessControlSettingsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of the data catalog.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogResponse
     *
     * @param string         $catalog
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetCatalogResponse
     */
    public function getCatalogWithOptions($catalog, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCatalog',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of the data catalog.
     *
     * @returns GetCatalogResponse
     *
     * @param string $catalog
     *
     * @return GetCatalogResponse
     */
    public function getCatalog($catalog)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogWithOptions($catalog, $headers, $runtime);
    }

    /**
     * Retrieves the details of a data catalog.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogByIdResponse
     *
     * @param string         $id
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetCatalogByIdResponse
     */
    public function getCatalogByIdWithOptions($id, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCatalogById',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/id/' . Url::percentEncode($id) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a data catalog.
     *
     * @returns GetCatalogByIdResponse
     *
     * @param string $id
     *
     * @return GetCatalogByIdResponse
     */
    public function getCatalogById($id)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogByIdWithOptions($id, $headers, $runtime);
    }

    /**
     * Retrieves the DLF data access role ARN and KMS key policy authorization statement required to configure BYOK SSE KMS for a catalog. This operation returns the DLF data access role and KMS key policy authorization statement required to configure BYOK SSE KMS. The customer master key is configured at the catalog level through oss.sse.kms.key-id. When creating a table, you can enable SSE KMS for the table by setting the table property oss.sse.kms.enabled=true. Tables with KMS encryption enabled and tables without encryption can coexist under the same catalog.
     *
     * @remarks
     * This operation returns the DLF data access role and KMS key policy authorization statement required to configure BYOK SSE KMS. The customer master key is configured at the catalog level through oss.sse.kms.key-id. When creating a table, you can enable SSE KMS for the table by setting the table property oss.sse.kms.enabled=true. Tables with KMS encryption enabled and tables without encryption can coexist under the same catalog.
     *
     * @param request - GetCatalogKmsGrantsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogKmsGrantsResponse
     *
     * @param string                     $catalog
     * @param GetCatalogKmsGrantsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetCatalogKmsGrantsResponse
     */
    public function getCatalogKmsGrantsWithOptions($catalog, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCatalogKmsGrants',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '/kms/grants',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogKmsGrantsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the DLF data access role ARN and KMS key policy authorization statement required to configure BYOK SSE KMS for a catalog. This operation returns the DLF data access role and KMS key policy authorization statement required to configure BYOK SSE KMS. The customer master key is configured at the catalog level through oss.sse.kms.key-id. When creating a table, you can enable SSE KMS for the table by setting the table property oss.sse.kms.enabled=true. Tables with KMS encryption enabled and tables without encryption can coexist under the same catalog.
     *
     * @remarks
     * This operation returns the DLF data access role and KMS key policy authorization statement required to configure BYOK SSE KMS. The customer master key is configured at the catalog level through oss.sse.kms.key-id. When creating a table, you can enable SSE KMS for the table by setting the table property oss.sse.kms.enabled=true. Tables with KMS encryption enabled and tables without encryption can coexist under the same catalog.
     *
     * @param request - GetCatalogKmsGrantsRequest
     *
     * @returns GetCatalogKmsGrantsResponse
     *
     * @param string                     $catalog
     * @param GetCatalogKmsGrantsRequest $request
     *
     * @return GetCatalogKmsGrantsResponse
     */
    public function getCatalogKmsGrants($catalog, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogKmsGrantsWithOptions($catalog, $request, $headers, $runtime);
    }

    /**
     * Retrieves the storage overview of a data catalog.
     *
     * @param request - GetCatalogSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogSummaryResponse
     *
     * @param string                   $catalogId
     * @param GetCatalogSummaryRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetCatalogSummaryResponse
     */
    public function getCatalogSummaryWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCatalogSummary',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/storage-summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage overview of a data catalog.
     *
     * @param request - GetCatalogSummaryRequest
     *
     * @returns GetCatalogSummaryResponse
     *
     * @param string                   $catalogId
     * @param GetCatalogSummaryRequest $request
     *
     * @return GetCatalogSummaryResponse
     */
    public function getCatalogSummary($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogSummaryWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the storage overview trends of a data catalog.
     *
     * @param request - GetCatalogSummaryTrendRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogSummaryTrendResponse
     *
     * @param string                        $catalogId
     * @param GetCatalogSummaryTrendRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetCatalogSummaryTrendResponse
     */
    public function getCatalogSummaryTrendWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['endDate'] = $request->endDate;
        }

        if (null !== $request->startDate) {
            @$query['startDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCatalogSummaryTrend',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/storage-summary/trend',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogSummaryTrendResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage overview trends of a data catalog.
     *
     * @param request - GetCatalogSummaryTrendRequest
     *
     * @returns GetCatalogSummaryTrendResponse
     *
     * @param string                        $catalogId
     * @param GetCatalogSummaryTrendRequest $request
     *
     * @return GetCatalogSummaryTrendResponse
     */
    public function getCatalogSummaryTrend($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogSummaryTrendWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Obtains temporary access credentials for a data lake catalog.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogTokenResponse
     *
     * @param string         $catalog
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetCatalogTokenResponse
     */
    public function getCatalogTokenWithOptions($catalog, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCatalogToken',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains temporary access credentials for a data lake catalog.
     *
     * @returns GetCatalogTokenResponse
     *
     * @param string $catalog
     *
     * @return GetCatalogTokenResponse
     */
    public function getCatalogToken($catalog)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCatalogTokenWithOptions($catalog, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specific database in a data lake.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatabaseResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetDatabaseResponse
     */
    public function getDatabaseWithOptions($catalogId, $database, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDatabase',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specific database in a data lake.
     *
     * @returns GetDatabaseResponse
     *
     * @param string $catalogId
     * @param string $database
     *
     * @return GetDatabaseResponse
     */
    public function getDatabase($catalogId, $database)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatabaseWithOptions($catalogId, $database, $headers, $runtime);
    }

    /**
     * Retrieves the database storage overview.
     *
     * @param request - GetDatabaseSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatabaseSummaryResponse
     *
     * @param string                    $catalogId
     * @param string                    $database
     * @param GetDatabaseSummaryRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDatabaseSummaryResponse
     */
    public function getDatabaseSummaryWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatabaseSummary',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/storage-summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatabaseSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the database storage overview.
     *
     * @param request - GetDatabaseSummaryRequest
     *
     * @returns GetDatabaseSummaryResponse
     *
     * @param string                    $catalogId
     * @param string                    $database
     * @param GetDatabaseSummaryRequest $request
     *
     * @return GetDatabaseSummaryResponse
     */
    public function getDatabaseSummary($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatabaseSummaryWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Queries the Iceberg database.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIcebergNamespaceResponse
     *
     * @param string         $catalogId
     * @param string         $namespace_
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetIcebergNamespaceResponse
     */
    public function getIcebergNamespaceWithOptions($catalogId, $namespace_, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIcebergNamespace',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/iceberg/dlf/v1/' . Url::percentEncode($catalogId) . '/namespaces/' . Url::percentEncode($namespace_) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIcebergNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Iceberg database.
     *
     * @returns GetIcebergNamespaceResponse
     *
     * @param string $catalogId
     * @param string $namespace_
     *
     * @return GetIcebergNamespaceResponse
     */
    public function getIcebergNamespace($catalogId, $namespace_)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIcebergNamespaceWithOptions($catalogId, $namespace_, $headers, $runtime);
    }

    /**
     * Retrieves the details of a table.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIcebergTableResponse
     *
     * @param string         $catalogId
     * @param string         $namespace_
     * @param string         $table
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetIcebergTableResponse
     */
    public function getIcebergTableWithOptions($catalogId, $namespace_, $table, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIcebergTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/iceberg/dlf/v1/' . Url::percentEncode($catalogId) . '/namespaces/' . Url::percentEncode($namespace_) . '/tables/' . Url::percentEncode($table) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIcebergTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a table.
     *
     * @returns GetIcebergTableResponse
     *
     * @param string $catalogId
     * @param string $namespace_
     * @param string $table
     *
     * @return GetIcebergTableResponse
     */
    public function getIcebergTable($catalogId, $namespace_, $table)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIcebergTableWithOptions($catalogId, $namespace_, $table, $headers, $runtime);
    }

    /**
     * Retrieves a query.
     *
     * @param request - GetQueryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQueryResponse
     *
     * @param string          $queryId
     * @param GetQueryRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetQueryResponse
     */
    public function getQueryWithOptions($queryId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetQuery',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/query/' . Url::percentEncode($queryId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a query.
     *
     * @param request - GetQueryRequest
     *
     * @returns GetQueryResponse
     *
     * @param string          $queryId
     * @param GetQueryRequest $request
     *
     * @return GetQueryResponse
     */
    public function getQuery($queryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQueryWithOptions($queryId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a receiver.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetReceiverResponse
     *
     * @param string         $receiver
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetReceiverResponse
     */
    public function getReceiverWithOptions($receiver, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetReceiver',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/receivers/' . Url::percentEncode($receiver) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetReceiverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a receiver.
     *
     * @returns GetReceiverResponse
     *
     * @param string $receiver
     *
     * @return GetReceiverResponse
     */
    public function getReceiver($receiver)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getReceiverWithOptions($receiver, $headers, $runtime);
    }

    /**
     * Queries the DLF activation status of in a region.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRegionStatusResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRegionStatusResponse
     */
    public function getRegionStatusWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRegionStatus',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/service/status',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRegionStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the DLF activation status of in a region.
     *
     * @returns GetRegionStatusResponse
     *
     * @return GetRegionStatusResponse
     */
    public function getRegionStatus()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRegionStatusWithOptions($headers, $runtime);
    }

    /**
     * Retrieves a role.
     *
     * @param request - GetRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRoleResponse
     *
     * @param GetRoleRequest $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRoleResponse
     */
    public function getRoleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->rolePrincipal) {
            @$query['rolePrincipal'] = $request->rolePrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRole',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a role.
     *
     * @param request - GetRoleRequest
     *
     * @returns GetRoleResponse
     *
     * @param GetRoleRequest $request
     *
     * @return GetRoleResponse
     */
    public function getRole($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRoleWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a share.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetShareResponse
     *
     * @param string         $share
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetShareResponse
     */
    public function getShareWithOptions($share, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetShare',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a share.
     *
     * @returns GetShareResponse
     *
     * @param string $share
     *
     * @return GetShareResponse
     */
    public function getShare($share)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getShareWithOptions($share, $headers, $runtime);
    }

    /**
     * Retrieves the details of a data table in a data lake.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string         $table
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetTableResponse
     */
    public function getTableWithOptions($catalogId, $database, $table, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a data table in a data lake.
     *
     * @returns GetTableResponse
     *
     * @param string $catalogId
     * @param string $database
     * @param string $table
     *
     * @return GetTableResponse
     */
    public function getTable($catalogId, $database, $table)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableWithOptions($catalogId, $database, $table, $headers, $runtime);
    }

    /**
     * Queries the compaction details of a table.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableCompactionResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string         $table
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetTableCompactionResponse
     */
    public function getTableCompactionWithOptions($catalogId, $database, $table, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTableCompaction',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/compaction',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableCompactionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the compaction details of a table.
     *
     * @returns GetTableCompactionResponse
     *
     * @param string $catalogId
     * @param string $database
     * @param string $table
     *
     * @return GetTableCompactionResponse
     */
    public function getTableCompaction($catalogId, $database, $table)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableCompactionWithOptions($catalogId, $database, $table, $headers, $runtime);
    }

    /**
     * Retrieves a table snapshot.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableSnapshotResponse
     *
     * @param string         $catalogId
     * @param string         $database
     * @param string         $table
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetTableSnapshotResponse
     */
    public function getTableSnapshotWithOptions($catalogId, $database, $table, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTableSnapshot',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/snapshot',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableSnapshotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a table snapshot.
     *
     * @returns GetTableSnapshotResponse
     *
     * @param string $catalogId
     * @param string $database
     * @param string $table
     *
     * @return GetTableSnapshotResponse
     */
    public function getTableSnapshot($catalogId, $database, $table)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableSnapshotWithOptions($catalogId, $database, $table, $headers, $runtime);
    }

    /**
     * Retrieves the table storage overview.
     *
     * @param request - GetTableSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableSummaryResponse
     *
     * @param string                 $catalogId
     * @param string                 $database
     * @param string                 $table
     * @param GetTableSummaryRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetTableSummaryResponse
     */
    public function getTableSummaryWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTableSummary',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/storage-summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the table storage overview.
     *
     * @param request - GetTableSummaryRequest
     *
     * @returns GetTableSummaryResponse
     *
     * @param string                 $catalogId
     * @param string                 $database
     * @param string                 $table
     * @param GetTableSummaryRequest $request
     *
     * @return GetTableSummaryResponse
     */
    public function getTableSummary($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableSummaryWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Obtains temporary access credentials for a data lake table.
     *
     * @param request - GetTableTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableTokenResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param GetTableTokenRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetTableTokenResponse
     */
    public function getTableTokenWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isInternal) {
            @$query['isInternal'] = $request->isInternal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTableToken',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains temporary access credentials for a data lake table.
     *
     * @param request - GetTableTokenRequest
     *
     * @returns GetTableTokenResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param GetTableTokenRequest $request
     *
     * @return GetTableTokenResponse
     */
    public function getTableToken($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableTokenWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves a user.
     *
     * @param request - GetUserRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserResponse
     *
     * @param GetUserRequest $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetUserResponse
     */
    public function getUserWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->userPrincipal) {
            @$query['userPrincipal'] = $request->userPrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUser',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a user.
     *
     * @param request - GetUserRequest
     *
     * @returns GetUserResponse
     *
     * @param GetUserRequest $request
     *
     * @return GetUserResponse
     */
    public function getUser($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUserWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the VPC configuration.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVpcConfigResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetVpcConfigResponse
     */
    public function getVpcConfigWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetVpcConfig',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/vpc',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetVpcConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the VPC configuration.
     *
     * @returns GetVpcConfigResponse
     *
     * @return GetVpcConfigResponse
     */
    public function getVpcConfig()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getVpcConfigWithOptions($headers, $runtime);
    }

    /**
     * Grants role permissions to users in batches.
     *
     * @param request - GrantRoleToUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GrantRoleToUsersResponse
     *
     * @param GrantRoleToUsersRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GrantRoleToUsersResponse
     */
    public function grantRoleToUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->rolePrincipal) {
            @$body['rolePrincipal'] = $request->rolePrincipal;
        }

        if (null !== $request->userPrincipals) {
            @$body['userPrincipals'] = $request->userPrincipals;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GrantRoleToUsers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles/grant',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return GrantRoleToUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants role permissions to users in batches.
     *
     * @param request - GrantRoleToUsersRequest
     *
     * @returns GrantRoleToUsersResponse
     *
     * @param GrantRoleToUsersRequest $request
     *
     * @return GrantRoleToUsersResponse
     */
    public function grantRoleToUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->grantRoleToUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists data catalogs.
     *
     * @param request - ListCatalogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCatalogsResponse
     *
     * @param ListCatalogsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListCatalogsResponse
     */
    public function listCatalogsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogNamePattern) {
            @$query['catalogNamePattern'] = $request->catalogNamePattern;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCatalogs',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCatalogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists data catalogs.
     *
     * @param request - ListCatalogsRequest
     *
     * @returns ListCatalogsResponse
     *
     * @param ListCatalogsRequest $request
     *
     * @return ListCatalogsResponse
     */
    public function listCatalogs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCatalogsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the list of databases in the data lake by using paging.
     *
     * @remarks
     * This operation returns the Data Lake Formation (DLF) data access role and Key Management Service (KMS) key policy authorization statements required to configure Bring Your Own Key (BYOK) server-side encryption (SSE) with KMS. The customer master key is configured at the catalog level by using the oss.sse.kms.key-id property. When you create a table, you can enable SSE-KMS for the table by setting the table property oss.sse.kms.enabled to true. Tables with KMS encryption enabled and tables without encryption can coexist in the same catalog.
     *
     * @param request - ListDatabaseDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatabaseDetailsResponse
     *
     * @param string                     $catalogId
     * @param ListDatabaseDetailsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListDatabaseDetailsResponse
     */
    public function listDatabaseDetailsWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseNamePattern) {
            @$query['databaseNamePattern'] = $request->databaseNamePattern;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatabaseDetails',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/database-details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatabaseDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the list of databases in the data lake by using paging.
     *
     * @remarks
     * This operation returns the Data Lake Formation (DLF) data access role and Key Management Service (KMS) key policy authorization statements required to configure Bring Your Own Key (BYOK) server-side encryption (SSE) with KMS. The customer master key is configured at the catalog level by using the oss.sse.kms.key-id property. When you create a table, you can enable SSE-KMS for the table by setting the table property oss.sse.kms.enabled to true. Tables with KMS encryption enabled and tables without encryption can coexist in the same catalog.
     *
     * @param request - ListDatabaseDetailsRequest
     *
     * @returns ListDatabaseDetailsResponse
     *
     * @param string                     $catalogId
     * @param ListDatabaseDetailsRequest $request
     *
     * @return ListDatabaseDetailsResponse
     */
    public function listDatabaseDetails($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatabaseDetailsWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Lists databases.
     *
     * @param request - ListDatabasesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatabasesResponse
     *
     * @param string               $catalogId
     * @param ListDatabasesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListDatabasesResponse
     */
    public function listDatabasesWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseNamePattern) {
            @$query['databaseNamePattern'] = $request->databaseNamePattern;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatabases',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatabasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists databases.
     *
     * @param request - ListDatabasesRequest
     *
     * @returns ListDatabasesResponse
     *
     * @param string               $catalogId
     * @param ListDatabasesRequest $request
     *
     * @return ListDatabasesResponse
     */
    public function listDatabases($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatabasesWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Lists functions.
     *
     * @param request - ListFunctionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFunctionsResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param ListFunctionsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListFunctionsResponse
     */
    public function listFunctionsWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->functionNamePattern) {
            @$query['functionNamePattern'] = $request->functionNamePattern;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFunctions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/functions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListFunctionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists functions.
     *
     * @param request - ListFunctionsRequest
     *
     * @returns ListFunctionsResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param ListFunctionsRequest $request
     *
     * @return ListFunctionsResponse
     */
    public function listFunctions($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listFunctionsWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Queries the list of Iceberg databases.
     *
     * @param request - ListIcebergNamespaceDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIcebergNamespaceDetailsResponse
     *
     * @param string                             $catalogId
     * @param ListIcebergNamespaceDetailsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListIcebergNamespaceDetailsResponse
     */
    public function listIcebergNamespaceDetailsWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->namespaceNamePattern) {
            @$query['namespaceNamePattern'] = $request->namespaceNamePattern;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIcebergNamespaceDetails',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/iceberg/dlf/v1/' . Url::percentEncode($catalogId) . '/namespace-details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIcebergNamespaceDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of Iceberg databases.
     *
     * @param request - ListIcebergNamespaceDetailsRequest
     *
     * @returns ListIcebergNamespaceDetailsResponse
     *
     * @param string                             $catalogId
     * @param ListIcebergNamespaceDetailsRequest $request
     *
     * @return ListIcebergNamespaceDetailsResponse
     */
    public function listIcebergNamespaceDetails($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIcebergNamespaceDetailsWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Lists the snapshots of an Iceberg table.
     *
     * @param request - ListIcebergSnapshotsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIcebergSnapshotsResponse
     *
     * @param string                      $catalogId
     * @param string                      $namespace_
     * @param string                      $table
     * @param ListIcebergSnapshotsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListIcebergSnapshotsResponse
     */
    public function listIcebergSnapshotsWithOptions($catalogId, $namespace_, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIcebergSnapshots',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/iceberg/dlf/v1/' . Url::percentEncode($catalogId) . '/namespaces/' . Url::percentEncode($namespace_) . '/tables/' . Url::percentEncode($table) . '/snapshots',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIcebergSnapshotsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the snapshots of an Iceberg table.
     *
     * @param request - ListIcebergSnapshotsRequest
     *
     * @returns ListIcebergSnapshotsResponse
     *
     * @param string                      $catalogId
     * @param string                      $namespace_
     * @param string                      $table
     * @param ListIcebergSnapshotsRequest $request
     *
     * @return ListIcebergSnapshotsResponse
     */
    public function listIcebergSnapshots($catalogId, $namespace_, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIcebergSnapshotsWithOptions($catalogId, $namespace_, $table, $request, $headers, $runtime);
    }

    /**
     * Queries the details of Iceberg tables.
     *
     * @param request - ListIcebergTableDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIcebergTableDetailsResponse
     *
     * @param string                         $catalogId
     * @param string                         $namespace_
     * @param ListIcebergTableDetailsRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListIcebergTableDetailsResponse
     */
    public function listIcebergTableDetailsWithOptions($catalogId, $namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->tableNamePattern) {
            @$query['tableNamePattern'] = $request->tableNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIcebergTableDetails',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/iceberg/dlf/v1/' . Url::percentEncode($catalogId) . '/namespaces/' . Url::percentEncode($namespace_) . '/table-details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIcebergTableDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of Iceberg tables.
     *
     * @param request - ListIcebergTableDetailsRequest
     *
     * @returns ListIcebergTableDetailsResponse
     *
     * @param string                         $catalogId
     * @param string                         $namespace_
     * @param ListIcebergTableDetailsRequest $request
     *
     * @return ListIcebergTableDetailsResponse
     */
    public function listIcebergTableDetails($catalogId, $namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIcebergTableDetailsWithOptions($catalogId, $namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the partition storage overview list.
     *
     * @param request - ListPartitionSummariesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPartitionSummariesResponse
     *
     * @param string                        $catalogId
     * @param string                        $database
     * @param string                        $table
     * @param ListPartitionSummariesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListPartitionSummariesResponse
     */
    public function listPartitionSummariesWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->partitionNamePattern) {
            @$query['partitionNamePattern'] = $request->partitionNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPartitionSummaries',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/partitions/storage-summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPartitionSummariesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the partition storage overview list.
     *
     * @param request - ListPartitionSummariesRequest
     *
     * @returns ListPartitionSummariesResponse
     *
     * @param string                        $catalogId
     * @param string                        $database
     * @param string                        $table
     * @param ListPartitionSummariesRequest $request
     *
     * @return ListPartitionSummariesResponse
     */
    public function listPartitionSummaries($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPartitionSummariesWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of partitions for a data table.
     *
     * @param request - ListPartitionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPartitionsResponse
     *
     * @param string                $catalogId
     * @param string                $database
     * @param string                $table
     * @param ListPartitionsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListPartitionsResponse
     */
    public function listPartitionsWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->partitionNamePattern) {
            @$query['partitionNamePattern'] = $request->partitionNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPartitions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/partitions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPartitionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of partitions for a data table.
     *
     * @param request - ListPartitionsRequest
     *
     * @returns ListPartitionsResponse
     *
     * @param string                $catalogId
     * @param string                $database
     * @param string                $table
     * @param ListPartitionsRequest $request
     *
     * @return ListPartitionsResponse
     */
    public function listPartitions($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPartitionsWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of partitions by name.
     *
     * @param request - ListPartitionsByNamesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPartitionsByNamesResponse
     *
     * @param string                       $catalogId
     * @param string                       $database
     * @param string                       $table
     * @param ListPartitionsByNamesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListPartitionsByNamesResponse
     */
    public function listPartitionsByNamesWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->specs) {
            @$body['specs'] = $request->specs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListPartitionsByNames',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/partitions/list-by-names',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPartitionsByNamesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of partitions by name.
     *
     * @param request - ListPartitionsByNamesRequest
     *
     * @returns ListPartitionsByNamesResponse
     *
     * @param string                       $catalogId
     * @param string                       $database
     * @param string                       $table
     * @param ListPartitionsByNamesRequest $request
     *
     * @return ListPartitionsByNamesResponse
     */
    public function listPartitionsByNames($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPartitionsByNamesWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves the permissions for a specified resource or principal.
     *
     * @param request - ListPermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPermissionsResponse
     *
     * @param string                 $catalogId
     * @param ListPermissionsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListPermissionsResponse
     */
    public function listPermissionsWithOptions($catalogId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->database) {
            @$query['database'] = $request->database;
        }

        if (null !== $request->function) {
            @$query['function'] = $request->function;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->principal) {
            @$query['principal'] = $request->principal;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        if (null !== $request->view) {
            @$query['view'] = $request->view;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPermissions',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/permissions/' . Url::percentEncode($catalogId) . '/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the permissions for a specified resource or principal.
     *
     * @param request - ListPermissionsRequest
     *
     * @returns ListPermissionsResponse
     *
     * @param string                 $catalogId
     * @param ListPermissionsRequest $request
     *
     * @return ListPermissionsResponse
     */
    public function listPermissions($catalogId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPermissionsWithOptions($catalogId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of provided shares.
     *
     * @param request - ListProvidedSharesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProvidedSharesResponse
     *
     * @param ListProvidedSharesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListProvidedSharesResponse
     */
    public function listProvidedSharesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProvidedShares',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/list/provided',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProvidedSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of provided shares.
     *
     * @param request - ListProvidedSharesRequest
     *
     * @returns ListProvidedSharesResponse
     *
     * @param ListProvidedSharesRequest $request
     *
     * @return ListProvidedSharesResponse
     */
    public function listProvidedShares($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProvidedSharesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of accepted shares.
     *
     * @param request - ListReceivedSharesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListReceivedSharesResponse
     *
     * @param ListReceivedSharesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListReceivedSharesResponse
     */
    public function listReceivedSharesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListReceivedShares',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/list/received',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListReceivedSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of accepted shares.
     *
     * @param request - ListReceivedSharesRequest
     *
     * @returns ListReceivedSharesResponse
     *
     * @param ListReceivedSharesRequest $request
     *
     * @return ListReceivedSharesResponse
     */
    public function listReceivedShares($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listReceivedSharesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of recipients.
     *
     * @param request - ListReceiversRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListReceiversResponse
     *
     * @param ListReceiversRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListReceiversResponse
     */
    public function listReceiversWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->receiverName) {
            @$query['receiverName'] = $request->receiverName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListReceivers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/receivers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListReceiversResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of recipients.
     *
     * @param request - ListReceiversRequest
     *
     * @returns ListReceiversResponse
     *
     * @param ListReceiversRequest $request
     *
     * @return ListReceiversResponse
     */
    public function listReceivers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listReceiversWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of users for a role.
     *
     * @param request - ListRoleUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRoleUsersResponse
     *
     * @param ListRoleUsersRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListRoleUsersResponse
     */
    public function listRoleUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->rolePrincipal) {
            @$query['rolePrincipal'] = $request->rolePrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRoleUsers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles/users/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRoleUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of users for a role.
     *
     * @param request - ListRoleUsersRequest
     *
     * @returns ListRoleUsersResponse
     *
     * @param ListRoleUsersRequest $request
     *
     * @return ListRoleUsersResponse
     */
    public function listRoleUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRoleUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of roles.
     *
     * @param request - ListRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRolesResponse
     *
     * @param ListRolesRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListRolesResponse
     */
    public function listRolesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->roleName) {
            @$query['roleName'] = $request->roleName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRoles',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of roles.
     *
     * @param request - ListRolesRequest
     *
     * @returns ListRolesResponse
     *
     * @param ListRolesRequest $request
     *
     * @return ListRolesResponse
     */
    public function listRoles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRolesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of receivers in a share.
     *
     * @param request - ListShareReceiversRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListShareReceiversResponse
     *
     * @param string                    $share
     * @param ListShareReceiversRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListShareReceiversResponse
     */
    public function listShareReceiversWithOptions($share, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListShareReceivers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '/receivers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListShareReceiversResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of receivers in a share.
     *
     * @param request - ListShareReceiversRequest
     *
     * @returns ListShareReceiversResponse
     *
     * @param string                    $share
     * @param ListShareReceiversRequest $request
     *
     * @return ListShareReceiversResponse
     */
    public function listShareReceivers($share, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listShareReceiversWithOptions($share, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of shared resources.
     *
     * @param request - ListShareResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListShareResourcesResponse
     *
     * @param string                    $share
     * @param ListShareResourcesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListShareResourcesResponse
     */
    public function listShareResourcesWithOptions($share, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListShareResources',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/share/shares/' . Url::percentEncode($share) . '/resources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListShareResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of shared resources.
     *
     * @param request - ListShareResourcesRequest
     *
     * @returns ListShareResourcesResponse
     *
     * @param string                    $share
     * @param ListShareResourcesRequest $request
     *
     * @return ListShareResourcesResponse
     */
    public function listShareResources($share, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listShareResourcesWithOptions($share, $request, $headers, $runtime);
    }

    /**
     * Lists the snapshots of a table.
     *
     * @param request - ListSnapshotsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSnapshotsResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param ListSnapshotsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListSnapshotsResponse
     */
    public function listSnapshotsWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSnapshots',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/snapshots',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSnapshotsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the snapshots of a table.
     *
     * @param request - ListSnapshotsRequest
     *
     * @returns ListSnapshotsResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param ListSnapshotsRequest $request
     *
     * @return ListSnapshotsResponse
     */
    public function listSnapshots($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSnapshotsWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of table details.
     *
     * @param request - ListTableDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTableDetailsResponse
     *
     * @param string                  $catalogId
     * @param string                  $database
     * @param ListTableDetailsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListTableDetailsResponse
     */
    public function listTableDetailsWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->tableNamePattern) {
            @$query['tableNamePattern'] = $request->tableNamePattern;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTableDetails',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/table-details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTableDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of table details.
     *
     * @param request - ListTableDetailsRequest
     *
     * @returns ListTableDetailsResponse
     *
     * @param string                  $catalogId
     * @param string                  $database
     * @param ListTableDetailsRequest $request
     *
     * @return ListTableDetailsResponse
     */
    public function listTableDetails($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTableDetailsWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of tables in the data lake.
     *
     * @param request - ListTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTablesResponse
     *
     * @param string            $catalogId
     * @param string            $database
     * @param ListTablesRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListTablesResponse
     */
    public function listTablesWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->tableNamePattern) {
            @$query['tableNamePattern'] = $request->tableNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTables',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of tables in the data lake.
     *
     * @param request - ListTablesRequest
     *
     * @returns ListTablesResponse
     *
     * @param string            $catalogId
     * @param string            $database
     * @param ListTablesRequest $request
     *
     * @return ListTablesResponse
     */
    public function listTables($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTablesWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of user roles.
     *
     * @param request - ListUserRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserRolesResponse
     *
     * @param ListUserRolesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListUserRolesResponse
     */
    public function listUserRolesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->userPrincipal) {
            @$query['userPrincipal'] = $request->userPrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserRoles',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/users/roles/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUserRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of user roles.
     *
     * @param request - ListUserRolesRequest
     *
     * @returns ListUserRolesResponse
     *
     * @param ListUserRolesRequest $request
     *
     * @return ListUserRolesResponse
     */
    public function listUserRoles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUserRolesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of users.
     *
     * @param request - ListUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListUsersResponse
     */
    public function listUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        if (null !== $request->userName) {
            @$query['userName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/users/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of users.
     *
     * @param request - ListUsersRequest
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     *
     * @return ListUsersResponse
     */
    public function listUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of view details.
     *
     * @param request - ListViewDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListViewDetailsResponse
     *
     * @param string                 $catalogId
     * @param string                 $database
     * @param ListViewDetailsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListViewDetailsResponse
     */
    public function listViewDetailsWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->viewNamePattern) {
            @$query['viewNamePattern'] = $request->viewNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListViewDetails',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/view-details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListViewDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of view details.
     *
     * @param request - ListViewDetailsRequest
     *
     * @returns ListViewDetailsResponse
     *
     * @param string                 $catalogId
     * @param string                 $database
     * @param ListViewDetailsRequest $request
     *
     * @return ListViewDetailsResponse
     */
    public function listViewDetails($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listViewDetailsWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of view names.
     *
     * @param request - ListViewsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListViewsResponse
     *
     * @param string           $catalogId
     * @param string           $database
     * @param ListViewsRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListViewsResponse
     */
    public function listViewsWithOptions($catalogId, $database, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['pageToken'] = $request->pageToken;
        }

        if (null !== $request->viewNamePattern) {
            @$query['viewNamePattern'] = $request->viewNamePattern;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListViews',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/views',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListViewsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of view names.
     *
     * @param request - ListViewsRequest
     *
     * @returns ListViewsResponse
     *
     * @param string           $catalogId
     * @param string           $database
     * @param ListViewsRequest $request
     *
     * @return ListViewsResponse
     */
    public function listViews($catalogId, $database, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listViewsWithOptions($catalogId, $database, $request, $headers, $runtime);
    }

    /**
     * 刷新单个分区的存储状态
     *
     * @remarks
     * 主动触发对指定登记分区底层数据文件实际存储状态的核验。
     * 常用于在分区刚转为归档（ARCHIVE）或冷归档（COLD_ARCHIVE）未满 2 天时提前确认归档完成以解除解冻等待限制，或在解冻等待（TO_RESTORE_WAITING）期间主动同步最新状态。
     * 核验为异步执行，请求受理成功后返回 HTTP 200（响应体为空 JSON 对象），可通过 ListPartitionsByNames 或 ListPartitions 查询分区的 storageRefreshStatus（PENDING 表示核验中、CONFIRMED 表示已确认一致、UNCONFIRMED 表示底层仍在沉降或解冻中、FAILED 表示核验失败）及最新存储状态。
     *
     * @param request - RefreshPartitionStorageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshPartitionStorageResponse
     *
     * @param string                         $catalogId
     * @param string                         $database
     * @param string                         $table
     * @param RefreshPartitionStorageRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return RefreshPartitionStorageResponse
     */
    public function refreshPartitionStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->partitionName) {
            @$body['partitionName'] = $request->partitionName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RefreshPartitionStorage',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/partitions/refresh-storage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RefreshPartitionStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 刷新单个分区的存储状态
     *
     * @remarks
     * 主动触发对指定登记分区底层数据文件实际存储状态的核验。
     * 常用于在分区刚转为归档（ARCHIVE）或冷归档（COLD_ARCHIVE）未满 2 天时提前确认归档完成以解除解冻等待限制，或在解冻等待（TO_RESTORE_WAITING）期间主动同步最新状态。
     * 核验为异步执行，请求受理成功后返回 HTTP 200（响应体为空 JSON 对象），可通过 ListPartitionsByNames 或 ListPartitions 查询分区的 storageRefreshStatus（PENDING 表示核验中、CONFIRMED 表示已确认一致、UNCONFIRMED 表示底层仍在沉降或解冻中、FAILED 表示核验失败）及最新存储状态。
     *
     * @param request - RefreshPartitionStorageRequest
     *
     * @returns RefreshPartitionStorageResponse
     *
     * @param string                         $catalogId
     * @param string                         $database
     * @param string                         $table
     * @param RefreshPartitionStorageRequest $request
     *
     * @return RefreshPartitionStorageResponse
     */
    public function refreshPartitionStorage($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshPartitionStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Refreshes the storage status of a specified non-partitioned table.
     *
     * @remarks
     * Proactively triggers the verification of the actual storage status of the underlying data files for non-partitioned internal tables whose storage types are managed at the table level. This operation is commonly used to confirm the completion of archiving in advance to initiate a restore operation when a table has been converted to ARCHIVE or COLD_ARCHIVE for less than two days, or to proactively synchronize the latest status during the TO_RESTORE_WAITING period. The verification is executed asynchronously. After the request is successfully accepted, an HTTP 200 status code is returned with an empty JSON object in the response body. You can call the GetTable operation to query the storageRefreshStatus of the table (PENDING indicates that the verification is in progress, CONFIRMED indicates that consistency is confirmed, UNCONFIRMED indicates that the underlying data is still transitioning or being restored, and FAILED indicates that the verification failed) and the latest storage status.
     *
     * @param request - RefreshTableStorageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshTableStorageResponse
     *
     * @param string                     $catalogId
     * @param string                     $database
     * @param string                     $table
     * @param RefreshTableStorageRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return RefreshTableStorageResponse
     */
    public function refreshTableStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RefreshTableStorage',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/refresh-storage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RefreshTableStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refreshes the storage status of a specified non-partitioned table.
     *
     * @remarks
     * Proactively triggers the verification of the actual storage status of the underlying data files for non-partitioned internal tables whose storage types are managed at the table level. This operation is commonly used to confirm the completion of archiving in advance to initiate a restore operation when a table has been converted to ARCHIVE or COLD_ARCHIVE for less than two days, or to proactively synchronize the latest status during the TO_RESTORE_WAITING period. The verification is executed asynchronously. After the request is successfully accepted, an HTTP 200 status code is returned with an empty JSON object in the response body. You can call the GetTable operation to query the storageRefreshStatus of the table (PENDING indicates that the verification is in progress, CONFIRMED indicates that consistency is confirmed, UNCONFIRMED indicates that the underlying data is still transitioning or being restored, and FAILED indicates that the verification failed) and the latest storage status.
     *
     * @param request - RefreshTableStorageRequest
     *
     * @returns RefreshTableStorageResponse
     *
     * @param string                     $catalogId
     * @param string                     $database
     * @param string                     $table
     * @param RefreshTableStorageRequest $request
     *
     * @return RefreshTableStorageResponse
     */
    public function refreshTableStorage($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshTableStorageWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Syncs users.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshUserSyncResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return RefreshUserSyncResponse
     */
    public function refreshUserSyncWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RefreshUserSync',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/usersync',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RefreshUserSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Syncs users.
     *
     * @returns RefreshUserSyncResponse
     *
     * @return RefreshUserSyncResponse
     */
    public function refreshUserSync()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshUserSyncWithOptions($headers, $runtime);
    }

    /**
     * Removes multiple users from a role.
     *
     * @param request - RevokeRoleFromUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeRoleFromUsersResponse
     *
     * @param RevokeRoleFromUsersRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return RevokeRoleFromUsersResponse
     */
    public function revokeRoleFromUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->rolePrincipal) {
            @$body['rolePrincipal'] = $request->rolePrincipal;
        }

        if (null !== $request->userPrincipals) {
            @$body['userPrincipals'] = $request->userPrincipals;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RevokeRoleFromUsers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles/revoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RevokeRoleFromUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes multiple users from a role.
     *
     * @param request - RevokeRoleFromUsersRequest
     *
     * @returns RevokeRoleFromUsersResponse
     *
     * @param RevokeRoleFromUsersRequest $request
     *
     * @return RevokeRoleFromUsersResponse
     */
    public function revokeRoleFromUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->revokeRoleFromUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Rolls back a table.
     *
     * @param request - RollbackTableRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RollbackTableResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param RollbackTableRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return RollbackTableResponse
     */
    public function rollbackTableWithOptions($catalogId, $database, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instant) {
            @$body['instant'] = $request->instant;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RollbackTable',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/' . Url::percentEncode($catalogId) . '/databases/' . Url::percentEncode($database) . '/tables/' . Url::percentEncode($table) . '/rollback',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RollbackTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rolls back a table.
     *
     * @param request - RollbackTableRequest
     *
     * @returns RollbackTableResponse
     *
     * @param string               $catalogId
     * @param string               $database
     * @param string               $table
     * @param RollbackTableRequest $request
     *
     * @return RollbackTableResponse
     */
    public function rollbackTable($catalogId, $database, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->rollbackTableWithOptions($catalogId, $database, $table, $request, $headers, $runtime);
    }

    /**
     * Submits a query.
     *
     * @param request - SubmitQueryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitQueryResponse
     *
     * @param SubmitQueryRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return SubmitQueryResponse
     */
    public function submitQueryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->defaultCatalog) {
            @$body['defaultCatalog'] = $request->defaultCatalog;
        }

        if (null !== $request->defaultDatabase) {
            @$body['defaultDatabase'] = $request->defaultDatabase;
        }

        if (null !== $request->limit) {
            @$body['limit'] = $request->limit;
        }

        if (null !== $request->sql) {
            @$body['sql'] = $request->sql;
        }

        if (null !== $request->tier) {
            @$body['tier'] = $request->tier;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitQuery',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SubmitQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a query.
     *
     * @param request - SubmitQueryRequest
     *
     * @returns SubmitQueryResponse
     *
     * @param SubmitQueryRequest $request
     *
     * @return SubmitQueryResponse
     */
    public function submitQuery($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->submitQueryWithOptions($request, $headers, $runtime);
    }

    /**
     * Subscribes to DLF in the current region.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubscribeResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return SubscribeResponse
     */
    public function subscribeWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'Subscribe',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/service/subscribe',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return SubscribeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Subscribes to DLF in the current region.
     *
     * @returns SubscribeResponse
     *
     * @return SubscribeResponse
     */
    public function subscribe()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->subscribeWithOptions($headers, $runtime);
    }

    /**
     * Deletes tags from resources.
     *
     * @param tmpReq - UntagResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UntagResourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceId) {
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'resourceId', 'json');
        }

        if (null !== $tmpReq->tagKey) {
            $request->tagKeyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tagKey, 'tagKey', 'json');
        }

        $query = [];
        if (null !== $request->all) {
            @$query['all'] = $request->all;
        }

        if (null !== $request->resourceIdShrink) {
            @$query['resourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKeyShrink) {
            @$query['tagKey'] = $request->tagKeyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/tags',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes tags from resources.
     *
     * @param request - UntagResourcesRequest
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     *
     * @return UntagResourcesResponse
     */
    public function untagResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->untagResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the tenant access control settings.
     *
     * @param request - UpdateAccessControlSettingsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAccessControlSettingsResponse
     *
     * @param UpdateAccessControlSettingsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateAccessControlSettingsResponse
     */
    public function updateAccessControlSettingsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->catalogVisibilityEnabled) {
            @$body['catalogVisibilityEnabled'] = $request->catalogVisibilityEnabled;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAccessControlSettings',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/access-control-settings',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAccessControlSettingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the tenant access control settings.
     *
     * @param request - UpdateAccessControlSettingsRequest
     *
     * @returns UpdateAccessControlSettingsResponse
     *
     * @param UpdateAccessControlSettingsRequest $request
     *
     * @return UpdateAccessControlSettingsResponse
     */
    public function updateAccessControlSettings($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAccessControlSettingsWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a role.
     *
     * @param request - UpdateRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRoleResponse
     *
     * @param UpdateRoleRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return UpdateRoleResponse
     */
    public function updateRoleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->rolePrincipal) {
            @$body['rolePrincipal'] = $request->rolePrincipal;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateRole',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a role.
     *
     * @param request - UpdateRoleRequest
     *
     * @returns UpdateRoleResponse
     *
     * @param UpdateRoleRequest $request
     *
     * @return UpdateRoleResponse
     */
    public function updateRole($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateRoleWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates role users.
     *
     * @param request - UpdateRoleUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRoleUsersResponse
     *
     * @param UpdateRoleUsersRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateRoleUsersResponse
     */
    public function updateRoleUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->rolePrincipal) {
            @$body['rolePrincipal'] = $request->rolePrincipal;
        }

        if (null !== $request->userPrincipals) {
            @$body['userPrincipals'] = $request->userPrincipals;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateRoleUsers',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/roles/users',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateRoleUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates role users.
     *
     * @param request - UpdateRoleUsersRequest
     *
     * @returns UpdateRoleUsersResponse
     *
     * @param UpdateRoleUsersRequest $request
     *
     * @return UpdateRoleUsersResponse
     */
    public function updateRoleUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateRoleUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the trusted VPC configuration.
     *
     * @param request - UpdateVpcConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcConfigResponse
     *
     * @param UpdateVpcConfigRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateVpcConfigResponse
     */
    public function updateVpcConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->removals) {
            @$body['removals'] = $request->removals;
        }

        if (null !== $request->updates) {
            @$body['updates'] = $request->updates;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcConfig',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/auth/vpc',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateVpcConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the trusted VPC configuration.
     *
     * @param request - UpdateVpcConfigRequest
     *
     * @returns UpdateVpcConfigResponse
     *
     * @param UpdateVpcConfigRequest $request
     *
     * @return UpdateVpcConfigResponse
     */
    public function updateVpcConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateVpcConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Validates the BYOK SSE-KMS configuration of a Catalog: performs an SSE-KMS write probe on the storage bucket using the issued temporary credentials. This operation only validates whether the specified customer master key (CMK) can be used for BYOK SSE-KMS of the Catalog. It does not automatically enable encryption for all tables in the Catalog. The CMK is configured at the Catalog level through oss.sse.kms.key-id. When creating a table, set the table property oss.sse.kms.enabled=true to enable SSE-KMS for the specified table.
     *
     * @remarks
     * This operation only validates whether the specified customer master key (CMK) can be used for BYOK SSE-KMS of the Catalog. It does not automatically enable encryption for all tables in the Catalog. The CMK is configured at the Catalog level through oss.sse.kms.key-id. When creating a table, set the table property oss.sse.kms.enabled=true to enable SSE-KMS for the specified table.
     *
     * @param request - VerifyCatalogKmsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyCatalogKmsResponse
     *
     * @param string                  $catalog
     * @param VerifyCatalogKmsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return VerifyCatalogKmsResponse
     */
    public function verifyCatalogKmsWithOptions($catalog, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->kmsKeyId) {
            @$body['kmsKeyId'] = $request->kmsKeyId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'VerifyCatalogKms',
            'version' => '2025-03-10',
            'protocol' => 'HTTPS',
            'pathname' => '/dlf/v1/catalogs/' . Url::percentEncode($catalog) . '/kms/verify',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return VerifyCatalogKmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the BYOK SSE-KMS configuration of a Catalog: performs an SSE-KMS write probe on the storage bucket using the issued temporary credentials. This operation only validates whether the specified customer master key (CMK) can be used for BYOK SSE-KMS of the Catalog. It does not automatically enable encryption for all tables in the Catalog. The CMK is configured at the Catalog level through oss.sse.kms.key-id. When creating a table, set the table property oss.sse.kms.enabled=true to enable SSE-KMS for the specified table.
     *
     * @remarks
     * This operation only validates whether the specified customer master key (CMK) can be used for BYOK SSE-KMS of the Catalog. It does not automatically enable encryption for all tables in the Catalog. The CMK is configured at the Catalog level through oss.sse.kms.key-id. When creating a table, set the table property oss.sse.kms.enabled=true to enable SSE-KMS for the specified table.
     *
     * @param request - VerifyCatalogKmsRequest
     *
     * @returns VerifyCatalogKmsResponse
     *
     * @param string                  $catalog
     * @param VerifyCatalogKmsRequest $request
     *
     * @return VerifyCatalogKmsResponse
     */
    public function verifyCatalogKms($catalog, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->verifyCatalogKmsWithOptions($catalog, $request, $headers, $runtime);
    }
}
