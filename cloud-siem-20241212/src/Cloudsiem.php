<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CancelCopilotTurnRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CancelCopilotTurnResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CheckUpgradeItemRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CheckUpgradeItemResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateAutoDisposeConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateAutoDisposeConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateCopilotChatRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateCopilotChatResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateCopilotChatShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateCopilotConversationRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateCopilotConversationResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataConnectorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataConnectorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSetRecordRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSetRecordResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSetRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSetResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSourceRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSourceResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDataSourceShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDetectionRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateDetectionRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateExportTaskRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateExportTaskResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateLogStoreRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateLogStoreResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateNormalizationRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateNormalizationRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateNormalizationRuleShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateNormalizationSchemaRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateNormalizationSchemaResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateProductRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateProductResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateResponseRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateResponseRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateVendorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\CreateVendorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataConnectorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataConnectorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSetRecordRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSetRecordResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSetRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSetResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSourceRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDataSourceResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDetectionRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteDetectionRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteLogStoreRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteLogStoreResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationRuleVersionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationRuleVersionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationSchemaRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteNormalizationSchemaResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteProductRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteProductResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteResponseRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteResponseRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteVendorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DeleteVendorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DisableDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\DisableDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\EnableDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\EnableDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteAutoDisposeRecordsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteAutoDisposeRecordsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteLogQueryRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteLogQueryResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteUpgradeRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ExecuteUpgradeResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetAlertRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetAlertResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetAutoDisposeConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetAutoDisposeConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotConversationRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotConversationResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotTurnByClientMessageIdRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotTurnByClientMessageIdResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotTurnRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetCopilotTurnResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataBatchIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataBatchIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataConnectorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataConnectorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataStorageRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataStorageResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDetectionStatisticRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDetectionStatisticResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetExportTaskRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetExportTaskResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetGlobalConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetGlobalConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetIncidentInvestigationRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetIncidentInvestigationResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetIncidentRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetIncidentResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetLogTicketRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetLogTicketResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationRuleVersionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationRuleVersionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationSchemaRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetNormalizationSchemaResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetRemoteConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetRemoteConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetResponseRuleStatisticRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetResponseRuleStatisticResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetUserConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetUserConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAlertAggregationsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAlertAggregationsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAlertsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAlertsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAutoDisposeEntitiesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAutoDisposeEntitiesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListAutoDisposeEntitiesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListCopilotMessagesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListCopilotMessagesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataConnectorsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataConnectorsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataConnectorsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataIngestionsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataIngestionsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataIngestionsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataIngestionTemplatesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataIngestionTemplatesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSetRecordsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSetRecordsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSetsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSetsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSetsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourcesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourcesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourcesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourceTemplatesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourceTemplatesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDataSourceTemplatesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDetectionRulesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDetectionRulesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListDetectionRulesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentInvestigationsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentInvestigationsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogProjectsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogProjectsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogRegionsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogRegionsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogStoresRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListLogStoresResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationCategoriesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationCategoriesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationFieldsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationFieldsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRuleCapacitiesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRuleCapacitiesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRuleCapacitiesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRulesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRulesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRulesShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRuleVersionsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationRuleVersionsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationSchemasRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationSchemasResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationSecurityDomainsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListNormalizationSecurityDomainsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListProductsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListProductsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListProductsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListQueryViewsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListQueryViewsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleFieldsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleFieldsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRulesRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRulesResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListTagsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListTagsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListTrafficStatisticsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListTrafficStatisticsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListTrafficStatisticsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListUpgradeItemsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListUpgradeItemsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListVendorsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListVendorsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListVendorsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\RefreshDataSourceRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\RefreshDataSourceResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ResetDataStorageRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ResetDataStorageResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ResumeCopilotTurnStreamRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ResumeCopilotTurnStreamResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ResumeCopilotTurnStreamShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\SetDefaultNormalizationRuleVersionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\SetDefaultNormalizationRuleVersionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAlertRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAlertResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAutoDisposeConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAutoDisposeConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAutoDisposeRecordRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateAutoDisposeRecordResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataBatchIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataBatchIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataBatchIngestionShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataConnectorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataConnectorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataIngestionRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataIngestionResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataIngestionTemplateRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataIngestionTemplateResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSetRecordRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSetRecordResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSetRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSetResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSourceRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSourceResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSourceTemplateRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSourceTemplateResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataSourceTemplateShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageDeliveryRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageDeliveryResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageDeliveryShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageTtlRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDataStorageTtlResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDetectionRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateDetectionRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateGlobalConfigRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateGlobalConfigResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateNormalizationRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateNormalizationRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateNormalizationRuleShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateNormalizationSchemaRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateNormalizationSchemaResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateProductRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateProductResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateResponseRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateResponseRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateTagsRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateTagsResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateTagsShrinkRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateVendorRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\UpdateVendorResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateLogStoreRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateLogStoreResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateNormalizationRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateNormalizationRuleResponse;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleRequest;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Cloudsiem extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'cloud-siem';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('cloud-siem', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Cancels a specified conversation turn of the security operations agent and returns the turn status after the cancellation request is processed.
     *
     * @remarks
     * Cancels a specified conversation turn of the security operations agent. Before calling this operation, call CreateCopilotConversation to create a conversation and obtain the ConversationId. Then, call CreateCopilotChat to initiate a streaming conversation and obtain the TurnId from the response.
     *
     * @param request - CancelCopilotTurnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCopilotTurnResponse
     *
     * @param CancelCopilotTurnRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CancelCopilotTurnResponse
     */
    public function cancelCopilotTurnWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        if (null !== $request->turnId) {
            @$body['TurnId'] = $request->turnId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CancelCopilotTurn',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCopilotTurnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a specified conversation turn of the security operations agent and returns the turn status after the cancellation request is processed.
     *
     * @remarks
     * Cancels a specified conversation turn of the security operations agent. Before calling this operation, call CreateCopilotConversation to create a conversation and obtain the ConversationId. Then, call CreateCopilotChat to initiate a streaming conversation and obtain the TurnId from the response.
     *
     * @param request - CancelCopilotTurnRequest
     *
     * @returns CancelCopilotTurnResponse
     *
     * @param CancelCopilotTurnRequest $request
     *
     * @return CancelCopilotTurnResponse
     */
    public function cancelCopilotTurn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCopilotTurnWithOptions($request, $runtime);
    }

    /**
     * Checks version upgrade items.
     *
     * @remarks
     * Checks the execution status of a specified upgrade item. When you call this operation, you must specify the upgrade item ID (UpgradeItemId). The response includes the checkpoint status (CheckStatus) and check result (CheckResult) of the upgrade item.
     *
     * @param request - CheckUpgradeItemRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckUpgradeItemResponse
     *
     * @param CheckUpgradeItemRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CheckUpgradeItemResponse
     */
    public function checkUpgradeItemWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->upgradeItemId) {
            @$body['UpgradeItemId'] = $request->upgradeItemId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CheckUpgradeItem',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckUpgradeItemResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks version upgrade items.
     *
     * @remarks
     * Checks the execution status of a specified upgrade item. When you call this operation, you must specify the upgrade item ID (UpgradeItemId). The response includes the checkpoint status (CheckStatus) and check result (CheckResult) of the upgrade item.
     *
     * @param request - CheckUpgradeItemRequest
     *
     * @returns CheckUpgradeItemResponse
     *
     * @param CheckUpgradeItemRequest $request
     *
     * @return CheckUpgradeItemResponse
     */
    public function checkUpgradeItem($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkUpgradeItemWithOptions($request, $runtime);
    }

    /**
     * Creates the automatic disposition configuration for users.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. Therefore, we provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateAutoDisposeConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAutoDisposeConfigResponse
     *
     * @param CreateAutoDisposeConfigRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAutoDisposeConfigResponse
     */
    public function createAutoDisposeConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoDecisionStatus) {
            @$body['AutoDecisionStatus'] = $request->autoDecisionStatus;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productCode) {
            @$body['ProductCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAutoDisposeConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAutoDisposeConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates the automatic disposition configuration for users.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. Therefore, we provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateAutoDisposeConfigRequest
     *
     * @returns CreateAutoDisposeConfigResponse
     *
     * @param CreateAutoDisposeConfigRequest $request
     *
     * @return CreateAutoDisposeConfigResponse
     */
    public function createAutoDisposeConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAutoDisposeConfigWithOptions($request, $runtime);
    }

    /**
     * Sends a message to the security operations agent and returns an event stream through Server-Sent Events (SSE). A conversation can be implicitly created in the same request during the first turn.
     *
     * @remarks
     * Sends a message to a security operations agent conversation and returns the results as a Server-Sent Events (SSE) event stream.
     *
     * @param tmpReq - CreateCopilotChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCopilotChatResponse
     *
     * @param CreateCopilotChatRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateCopilotChatResponse
     */
    public function createCopilotChatWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateCopilotChatShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->createConversation) {
            $request->createConversationShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->createConversation, 'CreateConversation', 'json');
        }

        if (null !== $tmpReq->messages) {
            $request->messagesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->messages, 'Messages', 'json');
        }

        $body = [];
        if (null !== $request->clientConversationId) {
            @$body['ClientConversationId'] = $request->clientConversationId;
        }

        if (null !== $request->clientMessageId) {
            @$body['ClientMessageId'] = $request->clientMessageId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->createConversationShrink) {
            @$body['CreateConversation'] = $request->createConversationShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->messagesShrink) {
            @$body['Messages'] = $request->messagesShrink;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->planMode) {
            @$body['PlanMode'] = $request->planMode;
        }

        if (null !== $request->projectId) {
            @$body['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->replaceTurnId) {
            @$body['ReplaceTurnId'] = $request->replaceTurnId;
        }

        if (null !== $request->routeTarget) {
            @$body['RouteTarget'] = $request->routeTarget;
        }

        if (null !== $request->source) {
            @$body['Source'] = $request->source;
        }

        if (null !== $request->stream) {
            @$body['Stream'] = $request->stream;
        }

        if (null !== $request->thinkingMode) {
            @$body['ThinkingMode'] = $request->thinkingMode;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCopilotChat',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield CreateCopilotChatResponse::fromMap([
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
     * Sends a message to the security operations agent and returns an event stream through Server-Sent Events (SSE). A conversation can be implicitly created in the same request during the first turn.
     *
     * @remarks
     * Sends a message to a security operations agent conversation and returns the results as a Server-Sent Events (SSE) event stream.
     *
     * @param tmpReq - CreateCopilotChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCopilotChatResponse
     *
     * @param CreateCopilotChatRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateCopilotChatResponse
     */
    public function createCopilotChatWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateCopilotChatShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->createConversation) {
            $request->createConversationShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->createConversation, 'CreateConversation', 'json');
        }

        if (null !== $tmpReq->messages) {
            $request->messagesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->messages, 'Messages', 'json');
        }

        $body = [];
        if (null !== $request->clientConversationId) {
            @$body['ClientConversationId'] = $request->clientConversationId;
        }

        if (null !== $request->clientMessageId) {
            @$body['ClientMessageId'] = $request->clientMessageId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->createConversationShrink) {
            @$body['CreateConversation'] = $request->createConversationShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->messagesShrink) {
            @$body['Messages'] = $request->messagesShrink;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->planMode) {
            @$body['PlanMode'] = $request->planMode;
        }

        if (null !== $request->projectId) {
            @$body['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->replaceTurnId) {
            @$body['ReplaceTurnId'] = $request->replaceTurnId;
        }

        if (null !== $request->routeTarget) {
            @$body['RouteTarget'] = $request->routeTarget;
        }

        if (null !== $request->source) {
            @$body['Source'] = $request->source;
        }

        if (null !== $request->stream) {
            @$body['Stream'] = $request->stream;
        }

        if (null !== $request->thinkingMode) {
            @$body['ThinkingMode'] = $request->thinkingMode;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCopilotChat',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);

        return CreateCopilotChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a message to the security operations agent and returns an event stream through Server-Sent Events (SSE). A conversation can be implicitly created in the same request during the first turn.
     *
     * @remarks
     * Sends a message to a security operations agent conversation and returns the results as a Server-Sent Events (SSE) event stream.
     *
     * @param request - CreateCopilotChatRequest
     *
     * @returns CreateCopilotChatResponse
     *
     * @param CreateCopilotChatRequest $request
     *
     * @return CreateCopilotChatResponse
     */
    public function createCopilotChat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCopilotChatWithOptions($request, $runtime);
    }

    /**
     * Creates a security operations agent session that belongs to the current tenant and owner, and returns the session ID, status, and session configuration.
     *
     * @remarks
     * Creates a security operations agent session.
     *
     * @param request - CreateCopilotConversationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCopilotConversationResponse
     *
     * @param CreateCopilotConversationRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateCopilotConversationResponse
     */
    public function createCopilotConversationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->planMode) {
            @$body['PlanMode'] = $request->planMode;
        }

        if (null !== $request->projectId) {
            @$body['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->thinkingMode) {
            @$body['ThinkingMode'] = $request->thinkingMode;
        }

        if (null !== $request->title) {
            @$body['Title'] = $request->title;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCopilotConversation',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCopilotConversationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a security operations agent session that belongs to the current tenant and owner, and returns the session ID, status, and session configuration.
     *
     * @remarks
     * Creates a security operations agent session.
     *
     * @param request - CreateCopilotConversationRequest
     *
     * @returns CreateCopilotConversationResponse
     *
     * @param CreateCopilotConversationRequest $request
     *
     * @return CreateCopilotConversationResponse
     */
    public function createCopilotConversation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCopilotConversationWithOptions($request, $runtime);
    }

    /**
     * Creates a collector.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - CreateDataConnectorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataConnectorResponse
     *
     * @param CreateDataConnectorRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDataConnectorResponse
     */
    public function createDataConnectorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->authConfigId) {
            @$body['AuthConfigId'] = $request->authConfigId;
        }

        if (null !== $request->authConfigProduct) {
            @$body['AuthConfigProduct'] = $request->authConfigProduct;
        }

        if (null !== $request->authConfigVendor) {
            @$body['AuthConfigVendor'] = $request->authConfigVendor;
        }

        if (null !== $request->dataConnectorConfig) {
            @$body['DataConnectorConfig'] = $request->dataConnectorConfig;
        }

        if (null !== $request->dataConnectorStatus) {
            @$body['DataConnectorStatus'] = $request->dataConnectorStatus;
        }

        if (null !== $request->dataConnectorType) {
            @$body['DataConnectorType'] = $request->dataConnectorType;
        }

        if (null !== $request->destDataSourceId) {
            @$body['DestDataSourceId'] = $request->destDataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->srcDataType) {
            @$body['SrcDataType'] = $request->srcDataType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataConnector',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a collector.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - CreateDataConnectorRequest
     *
     * @returns CreateDataConnectorResponse
     *
     * @param CreateDataConnectorRequest $request
     *
     * @return CreateDataConnectorResponse
     */
    public function createDataConnector($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataConnectorWithOptions($request, $runtime);
    }

    /**
     * Creates a data ingestion policy.
     *
     * @remarks
     * Creates a data ingestion policy to ingest log data from data sources into threat analysis.
     * Before you begin:
     * 1. Call the CreateDataSource operation to create a data source and obtain the data source ID (DataSourceId).
     * 2. Call the CreateNormalizationRule operation to create a normalization rule and obtain the normalization rule ID (NormalizationRuleId).
     *
     * @param request - CreateDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataIngestionResponse
     *
     * @param CreateDataIngestionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDataIngestionResponse
     */
    public function createDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->capacityCount) {
            @$body['CapacityCount'] = $request->capacityCount;
        }

        if (null !== $request->dataIngestionMode) {
            @$body['DataIngestionMode'] = $request->dataIngestionMode;
        }

        if (null !== $request->dataIngestionStateCode) {
            @$body['DataIngestionStateCode'] = $request->dataIngestionStateCode;
        }

        if (null !== $request->dataIngestionType) {
            @$body['DataIngestionType'] = $request->dataIngestionType;
        }

        if (null !== $request->dataSourceEditable) {
            @$body['DataSourceEditable'] = $request->dataSourceEditable;
        }

        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleEditable) {
            @$body['NormalizationRuleEditable'] = $request->normalizationRuleEditable;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->scanDataSourceId) {
            @$body['ScanDataSourceId'] = $request->scanDataSourceId;
        }

        if (null !== $request->streamJobId) {
            @$body['StreamJobId'] = $request->streamJobId;
        }

        if (null !== $request->updateTime) {
            @$body['UpdateTime'] = $request->updateTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data ingestion policy.
     *
     * @remarks
     * Creates a data ingestion policy to ingest log data from data sources into threat analysis.
     * Before you begin:
     * 1. Call the CreateDataSource operation to create a data source and obtain the data source ID (DataSourceId).
     * 2. Call the CreateNormalizationRule operation to create a normalization rule and obtain the normalization rule ID (NormalizationRuleId).
     *
     * @param request - CreateDataIngestionRequest
     *
     * @returns CreateDataIngestionResponse
     *
     * @param CreateDataIngestionRequest $request
     *
     * @return CreateDataIngestionResponse
     */
    public function createDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Creates a dataset.
     *
     * @param request - CreateDataSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataSetResponse
     *
     * @param CreateDataSetRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateDataSetResponse
     */
    public function createDataSetWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetDescription) {
            @$body['DataSetDescription'] = $request->dataSetDescription;
        }

        if (null !== $request->dataSetFieldKeyName) {
            @$body['DataSetFieldKeyName'] = $request->dataSetFieldKeyName;
        }

        if (null !== $request->dataSetFieldNames) {
            @$body['DataSetFieldNames'] = $request->dataSetFieldNames;
        }

        if (null !== $request->dataSetFileName) {
            @$body['DataSetFileName'] = $request->dataSetFileName;
        }

        if (null !== $request->dataSetName) {
            @$body['DataSetName'] = $request->dataSetName;
        }

        if (null !== $request->dataSetStatus) {
            @$body['DataSetStatus'] = $request->dataSetStatus;
        }

        if (null !== $request->dataSetType) {
            @$body['DataSetType'] = $request->dataSetType;
        }

        $bodyFlat = [];
        if (null !== $request->ipWhitelistRecognizers) {
            @$bodyFlat['IpWhitelistRecognizers'] = $request->ipWhitelistRecognizers;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataSet',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset.
     *
     * @param request - CreateDataSetRequest
     *
     * @returns CreateDataSetResponse
     *
     * @param CreateDataSetRequest $request
     *
     * @return CreateDataSetResponse
     */
    public function createDataSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataSetWithOptions($request, $runtime);
    }

    /**
     * Creates a record in a specified dataset.
     *
     * @remarks
     * Creates a record in a specified dataset.
     *
     * @param request - CreateDataSetRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataSetRecordResponse
     *
     * @param CreateDataSetRecordRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDataSetRecordResponse
     */
    public function createDataSetRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetRecordValues) {
            @$body['DataSetRecordValues'] = $request->dataSetRecordValues;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataSetRecord',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataSetRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a record in a specified dataset.
     *
     * @remarks
     * Creates a record in a specified dataset.
     *
     * @param request - CreateDataSetRecordRequest
     *
     * @returns CreateDataSetRecordResponse
     *
     * @param CreateDataSetRecordRequest $request
     *
     * @return CreateDataSetRecordResponse
     */
    public function createDataSetRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataSetRecordWithOptions($request, $runtime);
    }

    /**
     * Creates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves very complex JSON Configurations. We provide a supporting tool class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - CreateDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataSourceResponse
     *
     * @param CreateDataSourceRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDataSourceResponse
     */
    public function createDataSourceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDataSourceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataSourceIds) {
            $request->dataSourceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSourceIds, 'DataSourceIds', 'json');
        }

        if (null !== $tmpReq->dataSourceReferences) {
            $request->dataSourceReferencesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSourceReferences, 'DataSourceReferences', 'json');
        }

        $body = [];
        if (null !== $request->dataSourceFrom) {
            @$body['DataSourceFrom'] = $request->dataSourceFrom;
        }

        if (null !== $request->dataSourceIdsShrink) {
            @$body['DataSourceIds'] = $request->dataSourceIdsShrink;
        }

        if (null !== $request->dataSourceName) {
            @$body['DataSourceName'] = $request->dataSourceName;
        }

        if (null !== $request->dataSourceRecognizeEnabled) {
            @$body['DataSourceRecognizeEnabled'] = $request->dataSourceRecognizeEnabled;
        }

        if (null !== $request->dataSourceRecognizer) {
            @$body['DataSourceRecognizer'] = $request->dataSourceRecognizer;
        }

        if (null !== $request->dataSourceReferencesShrink) {
            @$body['DataSourceReferences'] = $request->dataSourceReferencesShrink;
        }

        $bodyFlat = [];
        if (null !== $request->dataSourceStores) {
            @$bodyFlat['DataSourceStores'] = $request->dataSourceStores;
        }

        if (null !== $request->dataSourceTemplateId) {
            @$body['DataSourceTemplateId'] = $request->dataSourceTemplateId;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->order) {
            @$body['Order'] = $request->order;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataSource',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves very complex JSON Configurations. We provide a supporting tool class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateDataSourceRequest
     *
     * @returns CreateDataSourceResponse
     *
     * @param CreateDataSourceRequest $request
     *
     * @return CreateDataSourceResponse
     */
    public function createDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataSourceWithOptions($request, $runtime);
    }

    /**
     * Creates a detection rule.
     *
     * @param request - CreateDetectionRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDetectionRuleResponse
     *
     * @param CreateDetectionRuleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDetectionRuleResponse
     */
    public function createDetectionRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertAttCk) {
            @$body['AlertAttCk'] = $request->alertAttCk;
        }

        if (null !== $request->alertAttCkMapping) {
            @$body['AlertAttCkMapping'] = $request->alertAttCkMapping;
        }

        if (null !== $request->alertDescription) {
            @$body['AlertDescription'] = $request->alertDescription;
        }

        if (null !== $request->alertLevel) {
            @$body['AlertLevel'] = $request->alertLevel;
        }

        if (null !== $request->alertLevelMapping) {
            @$body['AlertLevelMapping'] = $request->alertLevelMapping;
        }

        if (null !== $request->alertName) {
            @$body['AlertName'] = $request->alertName;
        }

        if (null !== $request->alertSchemaId) {
            @$body['AlertSchemaId'] = $request->alertSchemaId;
        }

        if (null !== $request->alertTacticId) {
            @$body['AlertTacticId'] = $request->alertTacticId;
        }

        if (null !== $request->alertThresholdCount) {
            @$body['AlertThresholdCount'] = $request->alertThresholdCount;
        }

        if (null !== $request->alertThresholdGroup) {
            @$body['AlertThresholdGroup'] = $request->alertThresholdGroup;
        }

        if (null !== $request->alertThresholdPeriod) {
            @$body['AlertThresholdPeriod'] = $request->alertThresholdPeriod;
        }

        if (null !== $request->alertType) {
            @$body['AlertType'] = $request->alertType;
        }

        if (null !== $request->alertTypeMapping) {
            @$body['AlertTypeMapping'] = $request->alertTypeMapping;
        }

        if (null !== $request->detectionExpressionContent) {
            @$body['DetectionExpressionContent'] = $request->detectionExpressionContent;
        }

        if (null !== $request->detectionExpressionType) {
            @$body['DetectionExpressionType'] = $request->detectionExpressionType;
        }

        if (null !== $request->detectionRuleDescription) {
            @$body['DetectionRuleDescription'] = $request->detectionRuleDescription;
        }

        if (null !== $request->detectionRuleName) {
            @$body['DetectionRuleName'] = $request->detectionRuleName;
        }

        if (null !== $request->detectionRuleStatus) {
            @$body['DetectionRuleStatus'] = $request->detectionRuleStatus;
        }

        if (null !== $request->detectionRuleTemplateId) {
            @$body['DetectionRuleTemplateId'] = $request->detectionRuleTemplateId;
        }

        if (null !== $request->detectionRuleTemplateVersion) {
            @$body['DetectionRuleTemplateVersion'] = $request->detectionRuleTemplateVersion;
        }

        if (null !== $request->detectionRuleType) {
            @$body['DetectionRuleType'] = $request->detectionRuleType;
        }

        if (null !== $request->detectionRules) {
            @$body['DetectionRules'] = $request->detectionRules;
        }

        if (null !== $request->entityMappings) {
            @$body['EntityMappings'] = $request->entityMappings;
        }

        if (null !== $request->incidentAggregationExpression) {
            @$body['IncidentAggregationExpression'] = $request->incidentAggregationExpression;
        }

        if (null !== $request->incidentAggregationType) {
            @$body['IncidentAggregationType'] = $request->incidentAggregationType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logCategoryId) {
            @$body['LogCategoryId'] = $request->logCategoryId;
        }

        if (null !== $request->logSchemaId) {
            @$body['LogSchemaId'] = $request->logSchemaId;
        }

        if (null !== $request->playbookParameters) {
            @$body['PlaybookParameters'] = $request->playbookParameters;
        }

        if (null !== $request->playbookUuid) {
            @$body['PlaybookUuid'] = $request->playbookUuid;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->scheduleBeginTime) {
            @$body['ScheduleBeginTime'] = $request->scheduleBeginTime;
        }

        if (null !== $request->scheduleExpression) {
            @$body['ScheduleExpression'] = $request->scheduleExpression;
        }

        if (null !== $request->scheduleMaxRetries) {
            @$body['ScheduleMaxRetries'] = $request->scheduleMaxRetries;
        }

        if (null !== $request->scheduleMaxTimeout) {
            @$body['ScheduleMaxTimeout'] = $request->scheduleMaxTimeout;
        }

        if (null !== $request->scheduleType) {
            @$body['ScheduleType'] = $request->scheduleType;
        }

        if (null !== $request->scheduleWindow) {
            @$body['ScheduleWindow'] = $request->scheduleWindow;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDetectionRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDetectionRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a detection rule.
     *
     * @param request - CreateDetectionRuleRequest
     *
     * @returns CreateDetectionRuleResponse
     *
     * @param CreateDetectionRuleRequest $request
     *
     * @return CreateDetectionRuleResponse
     */
    public function createDetectionRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDetectionRuleWithOptions($request, $runtime);
    }

    /**
     * Creates an export task.
     *
     * @param request - CreateExportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExportTaskResponse
     *
     * @param CreateExportTaskRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateExportTaskResponse
     */
    public function createExportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->exportTaskParameter) {
            @$body['ExportTaskParameter'] = $request->exportTaskParameter;
        }

        if (null !== $request->exportTaskType) {
            @$body['ExportTaskType'] = $request->exportTaskType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateExportTask',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateExportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an export task.
     *
     * @param request - CreateExportTaskRequest
     *
     * @returns CreateExportTaskResponse
     *
     * @param CreateExportTaskRequest $request
     *
     * @return CreateExportTaskResponse
     */
    public function createExportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createExportTaskWithOptions($request, $runtime);
    }

    /**
     * Creates restricted user-side storage.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateLogStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLogStoreResponse
     *
     * @param CreateLogStoreRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateLogStoreResponse
     */
    public function createLogStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLogStore',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLogStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates restricted user-side storage.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateLogStoreRequest
     *
     * @returns CreateLogStoreResponse
     *
     * @param CreateLogStoreRequest $request
     *
     * @return CreateLogStoreResponse
     */
    public function createLogStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLogStoreWithOptions($request, $runtime);
    }

    /**
     * Creates a normalization rule.
     *
     * @remarks
     * The request parameter JsonConfig is a complex JSON configuration. A supporting utility class is provided to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - CreateNormalizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNormalizationRuleResponse
     *
     * @param CreateNormalizationRuleRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateNormalizationRuleResponse
     */
    public function createNormalizationRuleWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateNormalizationRuleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->normalizationRuleIds) {
            $request->normalizationRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->normalizationRuleIds, 'NormalizationRuleIds', 'json');
        }

        $body = [];
        if (null !== $request->extendContentPacked) {
            @$body['ExtendContentPacked'] = $request->extendContentPacked;
        }

        if (null !== $request->extendFieldStoreMode) {
            @$body['ExtendFieldStoreMode'] = $request->extendFieldStoreMode;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationRuleDescription) {
            @$body['NormalizationRuleDescription'] = $request->normalizationRuleDescription;
        }

        if (null !== $request->normalizationRuleExpression) {
            @$body['NormalizationRuleExpression'] = $request->normalizationRuleExpression;
        }

        if (null !== $request->normalizationRuleFormat) {
            @$body['NormalizationRuleFormat'] = $request->normalizationRuleFormat;
        }

        if (null !== $request->normalizationRuleIdsShrink) {
            @$body['NormalizationRuleIds'] = $request->normalizationRuleIdsShrink;
        }

        if (null !== $request->normalizationRuleMode) {
            @$body['NormalizationRuleMode'] = $request->normalizationRuleMode;
        }

        if (null !== $request->normalizationRuleName) {
            @$body['NormalizationRuleName'] = $request->normalizationRuleName;
        }

        if (null !== $request->normalizationRuleType) {
            @$body['NormalizationRuleType'] = $request->normalizationRuleType;
        }

        if (null !== $request->normalizationRuleVersion) {
            @$body['NormalizationRuleVersion'] = $request->normalizationRuleVersion;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNormalizationRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNormalizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a normalization rule.
     *
     * @remarks
     * The request parameter JsonConfig is a complex JSON configuration. A supporting utility class is provided to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateNormalizationRuleRequest
     *
     * @returns CreateNormalizationRuleResponse
     *
     * @param CreateNormalizationRuleRequest $request
     *
     * @return CreateNormalizationRuleResponse
     */
    public function createNormalizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNormalizationRuleWithOptions($request, $runtime);
    }

    /**
     * Creates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON configurations. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateNormalizationSchemaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNormalizationSchemaResponse
     *
     * @param CreateNormalizationSchemaRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateNormalizationSchemaResponse
     */
    public function createNormalizationSchemaWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationFieldSource) {
            @$body['NormalizationFieldSource'] = $request->normalizationFieldSource;
        }

        if (null !== $request->normalizationFields) {
            @$body['NormalizationFields'] = $request->normalizationFields;
        }

        if (null !== $request->normalizationSchemaDescription) {
            @$body['NormalizationSchemaDescription'] = $request->normalizationSchemaDescription;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSchemaName) {
            @$body['NormalizationSchemaName'] = $request->normalizationSchemaName;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->targetLogStore) {
            @$body['TargetLogStore'] = $request->targetLogStore;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNormalizationSchema',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNormalizationSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON configurations. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateNormalizationSchemaRequest
     *
     * @returns CreateNormalizationSchemaResponse
     *
     * @param CreateNormalizationSchemaRequest $request
     *
     * @return CreateNormalizationSchemaResponse
     */
    public function createNormalizationSchema($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNormalizationSchemaWithOptions($request, $runtime);
    }

    /**
     * Creates a product.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateProductRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProductResponse
     *
     * @param CreateProductRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateProductResponse
     */
    public function createProductWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productName) {
            @$body['ProductName'] = $request->productName;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateProduct',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a product.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateProductRequest
     *
     * @returns CreateProductResponse
     *
     * @param CreateProductRequest $request
     *
     * @return CreateProductResponse
     */
    public function createProduct($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createProductWithOptions($request, $runtime);
    }

    /**
     * Creates an automated response rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To help you configure it, a utility class with specific configuration examples is provided. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateResponseRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResponseRuleResponse
     *
     * @param CreateResponseRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateResponseRuleResponse
     */
    public function createResponseRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseActionConfig) {
            @$body['ResponseActionConfig'] = $request->responseActionConfig;
        }

        if (null !== $request->responseActionType) {
            @$body['ResponseActionType'] = $request->responseActionType;
        }

        if (null !== $request->responseExecutionCondition) {
            @$body['ResponseExecutionCondition'] = $request->responseExecutionCondition;
        }

        if (null !== $request->responseExecutionMode) {
            @$body['ResponseExecutionMode'] = $request->responseExecutionMode;
        }

        if (null !== $request->responseRuleName) {
            @$body['ResponseRuleName'] = $request->responseRuleName;
        }

        if (null !== $request->responseRulePriority) {
            @$body['ResponseRulePriority'] = $request->responseRulePriority;
        }

        if (null !== $request->responseRuleRemark) {
            @$body['ResponseRuleRemark'] = $request->responseRuleRemark;
        }

        if (null !== $request->responseTriggerType) {
            @$body['ResponseTriggerType'] = $request->responseTriggerType;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateResponseRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateResponseRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an automated response rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To help you configure it, a utility class with specific configuration examples is provided. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - CreateResponseRuleRequest
     *
     * @returns CreateResponseRuleResponse
     *
     * @param CreateResponseRuleRequest $request
     *
     * @return CreateResponseRuleResponse
     */
    public function createResponseRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createResponseRuleWithOptions($request, $runtime);
    }

    /**
     * Creates a vendor.
     *
     * @remarks
     * Creates a vendor. Before you call this operation, make sure that you have purchased the Cloud SIEM service and have a valid order. If you have not purchased the service or the order has expired, the API returns the error "The order doesn\\"t exist or is expired.". Purchase or renew the service before you call this operation.
     *
     * @param request - CreateVendorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVendorResponse
     *
     * @param CreateVendorRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateVendorResponse
     */
    public function createVendorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateVendor',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVendorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a vendor.
     *
     * @remarks
     * Creates a vendor. Before you call this operation, make sure that you have purchased the Cloud SIEM service and have a valid order. If you have not purchased the service or the order has expired, the API returns the error "The order doesn\\"t exist or is expired.". Purchase or renew the service before you call this operation.
     *
     * @param request - CreateVendorRequest
     *
     * @returns CreateVendorResponse
     *
     * @param CreateVendorRequest $request
     *
     * @return CreateVendorResponse
     */
    public function createVendor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVendorWithOptions($request, $runtime);
    }

    /**
     * Updates a collector.
     *
     * @param request - DeleteDataConnectorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataConnectorResponse
     *
     * @param DeleteDataConnectorRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDataConnectorResponse
     */
    public function deleteDataConnectorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataConnectorId) {
            @$body['DataConnectorId'] = $request->dataConnectorId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataConnector',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a collector.
     *
     * @param request - DeleteDataConnectorRequest
     *
     * @returns DeleteDataConnectorResponse
     *
     * @param DeleteDataConnectorRequest $request
     *
     * @return DeleteDataConnectorResponse
     */
    public function deleteDataConnector($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataConnectorWithOptions($request, $runtime);
    }

    /**
     * Deletes an ingestion policy.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - DeleteDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataIngestionResponse
     *
     * @param DeleteDataIngestionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDataIngestionResponse
     */
    public function deleteDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionId) {
            @$body['DataIngestionId'] = $request->dataIngestionId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an ingestion policy.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - DeleteDataIngestionRequest
     *
     * @returns DeleteDataIngestionResponse
     *
     * @param DeleteDataIngestionRequest $request
     *
     * @return DeleteDataIngestionResponse
     */
    public function deleteDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Deletes a dataset.
     *
     * @param request - DeleteDataSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataSetResponse
     *
     * @param DeleteDataSetRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteDataSetResponse
     */
    public function deleteDataSetWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataSet',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a dataset.
     *
     * @param request - DeleteDataSetRequest
     *
     * @returns DeleteDataSetResponse
     *
     * @param DeleteDataSetRequest $request
     *
     * @return DeleteDataSetResponse
     */
    public function deleteDataSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataSetWithOptions($request, $runtime);
    }

    /**
     * Deletes dataset records.
     *
     * @param request - DeleteDataSetRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataSetRecordResponse
     *
     * @param DeleteDataSetRecordRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDataSetRecordResponse
     */
    public function deleteDataSetRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetRecordIds) {
            @$body['DataSetRecordIds'] = $request->dataSetRecordIds;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataSetRecord',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataSetRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes dataset records.
     *
     * @param request - DeleteDataSetRecordRequest
     *
     * @returns DeleteDataSetRecordResponse
     *
     * @param DeleteDataSetRecordRequest $request
     *
     * @return DeleteDataSetRecordResponse
     */
    public function deleteDataSetRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataSetRecordWithOptions($request, $runtime);
    }

    /**
     * Deletes a data source.
     *
     * @remarks
     * Deletes a specified data source.
     * Before you begin: The calling account must have a valid subscription to the SIEM data source management value-added service.
     *
     * @param request - DeleteDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataSourceResponse
     *
     * @param DeleteDataSourceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDataSourceResponse
     */
    public function deleteDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataSource',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a data source.
     *
     * @remarks
     * Deletes a specified data source.
     * Before you begin: The calling account must have a valid subscription to the SIEM data source management value-added service.
     *
     * @param request - DeleteDataSourceRequest
     *
     * @returns DeleteDataSourceResponse
     *
     * @param DeleteDataSourceRequest $request
     *
     * @return DeleteDataSourceResponse
     */
    public function deleteDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataSourceWithOptions($request, $runtime);
    }

    /**
     * Deletes a detection rule.
     *
     * @param request - DeleteDetectionRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDetectionRuleResponse
     *
     * @param DeleteDetectionRuleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDetectionRuleResponse
     */
    public function deleteDetectionRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->detectionRuleId) {
            @$body['DetectionRuleId'] = $request->detectionRuleId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDetectionRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDetectionRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a detection rule.
     *
     * @param request - DeleteDetectionRuleRequest
     *
     * @returns DeleteDetectionRuleResponse
     *
     * @param DeleteDetectionRuleRequest $request
     *
     * @return DeleteDetectionRuleResponse
     */
    public function deleteDetectionRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDetectionRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes a Logstore.
     *
     * @remarks
     * Deletes a Logstore in a Simple Log Service project.
     * Before you begin:
     * - LogProjectName and LogStoreName are required parameters.
     * - Only channel-type projects are supported. The project name format is aliyun-cloudsiem-channel-{user ID}-{region}. You can obtain the project name by calling ListLogProjects. Logstores in data-type projects cannot be deleted.
     * - The target Logstore must have been created by calling CreateLogStore.
     *
     * @param request - DeleteLogStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLogStoreResponse
     *
     * @param DeleteLogStoreRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteLogStoreResponse
     */
    public function deleteLogStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteLogStore',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLogStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Logstore.
     *
     * @remarks
     * Deletes a Logstore in a Simple Log Service project.
     * Before you begin:
     * - LogProjectName and LogStoreName are required parameters.
     * - Only channel-type projects are supported. The project name format is aliyun-cloudsiem-channel-{user ID}-{region}. You can obtain the project name by calling ListLogProjects. Logstores in data-type projects cannot be deleted.
     * - The target Logstore must have been created by calling CreateLogStore.
     *
     * @param request - DeleteLogStoreRequest
     *
     * @returns DeleteLogStoreResponse
     *
     * @param DeleteLogStoreRequest $request
     *
     * @return DeleteLogStoreResponse
     */
    public function deleteLogStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLogStoreWithOptions($request, $runtime);
    }

    /**
     * Deletes a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON Configurations. We provide a utility class to help you with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNormalizationRuleResponse
     *
     * @param DeleteNormalizationRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteNormalizationRuleResponse
     */
    public function deleteNormalizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNormalizationRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNormalizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON Configurations. We provide a utility class to help you with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationRuleRequest
     *
     * @returns DeleteNormalizationRuleResponse
     *
     * @param DeleteNormalizationRuleRequest $request
     *
     * @return DeleteNormalizationRuleResponse
     */
    public function deleteNormalizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNormalizationRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes a normalization rule version.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a supporting utility class to help you with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationRuleVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNormalizationRuleVersionResponse
     *
     * @param DeleteNormalizationRuleVersionRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteNormalizationRuleVersionResponse
     */
    public function deleteNormalizationRuleVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationRuleVersion) {
            @$body['NormalizationRuleVersion'] = $request->normalizationRuleVersion;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNormalizationRuleVersion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNormalizationRuleVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a normalization rule version.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a supporting utility class to help you with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationRuleVersionRequest
     *
     * @returns DeleteNormalizationRuleVersionResponse
     *
     * @param DeleteNormalizationRuleVersionRequest $request
     *
     * @return DeleteNormalizationRuleVersionResponse
     */
    public function deleteNormalizationRuleVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNormalizationRuleVersionWithOptions($request, $runtime);
    }

    /**
     * Deletes a normalization schema.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A utility class is provided to help you configure it. For specific configuration examples, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationSchemaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNormalizationSchemaResponse
     *
     * @param DeleteNormalizationSchemaRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteNormalizationSchemaResponse
     */
    public function deleteNormalizationSchemaWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNormalizationSchema',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNormalizationSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a normalization schema.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A utility class is provided to help you configure it. For specific configuration examples, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteNormalizationSchemaRequest
     *
     * @returns DeleteNormalizationSchemaResponse
     *
     * @param DeleteNormalizationSchemaRequest $request
     *
     * @return DeleteNormalizationSchemaResponse
     */
    public function deleteNormalizationSchema($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNormalizationSchemaWithOptions($request, $runtime);
    }

    /**
     * Deletes a product.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteProductRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProductResponse
     *
     * @param DeleteProductRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteProductResponse
     */
    public function deleteProductWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteProduct',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a product.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - DeleteProductRequest
     *
     * @returns DeleteProductResponse
     *
     * @param DeleteProductRequest $request
     *
     * @return DeleteProductResponse
     */
    public function deleteProduct($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteProductWithOptions($request, $runtime);
    }

    /**
     * Deletes an automated response rule.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - DeleteResponseRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResponseRuleResponse
     *
     * @param DeleteResponseRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteResponseRuleResponse
     */
    public function deleteResponseRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseRuleId) {
            @$body['ResponseRuleId'] = $request->responseRuleId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteResponseRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteResponseRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an automated response rule.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - DeleteResponseRuleRequest
     *
     * @returns DeleteResponseRuleResponse
     *
     * @param DeleteResponseRuleRequest $request
     *
     * @return DeleteResponseRuleResponse
     */
    public function deleteResponseRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteResponseRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes a vendor.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - DeleteVendorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVendorResponse
     *
     * @param DeleteVendorRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteVendorResponse
     */
    public function deleteVendorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteVendor',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVendorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a vendor.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - DeleteVendorRequest
     *
     * @returns DeleteVendorResponse
     *
     * @param DeleteVendorRequest $request
     *
     * @return DeleteVendorResponse
     */
    public function deleteVendor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVendorWithOptions($request, $runtime);
    }

    /**
     * Stops the ingestion policy.
     *
     * @remarks
     * Notification sending is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - DisableDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableDataIngestionResponse
     *
     * @param DisableDataIngestionRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DisableDataIngestionResponse
     */
    public function disableDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionId) {
            @$body['DataIngestionId'] = $request->dataIngestionId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DisableDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the ingestion policy.
     *
     * @remarks
     * Notification sending is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - DisableDataIngestionRequest
     *
     * @returns DisableDataIngestionResponse
     *
     * @param DisableDataIngestionRequest $request
     *
     * @return DisableDataIngestionResponse
     */
    public function disableDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Starts the access policy.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - EnableDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableDataIngestionResponse
     *
     * @param EnableDataIngestionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return EnableDataIngestionResponse
     */
    public function enableDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionId) {
            @$body['DataIngestionId'] = $request->dataIngestionId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'EnableDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts the access policy.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - EnableDataIngestionRequest
     *
     * @returns EnableDataIngestionResponse
     *
     * @param EnableDataIngestionRequest $request
     *
     * @return EnableDataIngestionResponse
     */
    public function enableDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Manually handles alerts in batches.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. A supporting utility class is provided to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ExecuteAutoDisposeRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteAutoDisposeRecordsResponse
     *
     * @param ExecuteAutoDisposeRecordsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ExecuteAutoDisposeRecordsResponse
     */
    public function executeAutoDisposeRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $bodyFlat = [];
        if (null !== $request->selectedEntityList) {
            @$bodyFlat['SelectedEntityList'] = $request->selectedEntityList;
        }

        if (null !== $request->unSelectedEntityList) {
            @$bodyFlat['UnSelectedEntityList'] = $request->unSelectedEntityList;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteAutoDisposeRecords',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteAutoDisposeRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manually handles alerts in batches.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. A supporting utility class is provided to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ExecuteAutoDisposeRecordsRequest
     *
     * @returns ExecuteAutoDisposeRecordsResponse
     *
     * @param ExecuteAutoDisposeRecordsRequest $request
     *
     * @return ExecuteAutoDisposeRecordsResponse
     */
    public function executeAutoDisposeRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeAutoDisposeRecordsWithOptions($request, $runtime);
    }

    /**
     * Executes a data query.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ExecuteLogQueryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteLogQueryResponse
     *
     * @param ExecuteLogQueryRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ExecuteLogQueryResponse
     */
    public function executeLogQueryWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->extendContentPacked) {
            @$body['ExtendContentPacked'] = $request->extendContentPacked;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logCondition) {
            @$body['LogCondition'] = $request->logCondition;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logQuery) {
            @$body['LogQuery'] = $request->logQuery;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteLogQuery',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteLogQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a data query.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ExecuteLogQueryRequest
     *
     * @returns ExecuteLogQueryResponse
     *
     * @param ExecuteLogQueryRequest $request
     *
     * @return ExecuteLogQueryResponse
     */
    public function executeLogQuery($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeLogQueryWithOptions($request, $runtime);
    }

    /**
     * Performs a version upgrade.
     *
     * @remarks
     * The JsonConfig input parameter is a complex JSON configuration string. We provide a utility class to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     * ### Before you begin
     * 1. Before calling this operation, ensure that a pending upgrade order exists (created through the Alibaba Cloud Management Console or a business flow).
     * 2. Call ListUpgradeItems to view the items that can be upgraded, and call CheckUpgradeItem to perform a dry run.
     * 3. If no items can be upgraded, the API returns an error.
     *
     * @param request - ExecuteUpgradeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteUpgradeResponse
     *
     * @param ExecuteUpgradeRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ExecuteUpgradeResponse
     */
    public function executeUpgradeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteUpgrade',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteUpgradeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a version upgrade.
     *
     * @remarks
     * The JsonConfig input parameter is a complex JSON configuration string. We provide a utility class to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     * ### Before you begin
     * 1. Before calling this operation, ensure that a pending upgrade order exists (created through the Alibaba Cloud Management Console or a business flow).
     * 2. Call ListUpgradeItems to view the items that can be upgraded, and call CheckUpgradeItem to perform a dry run.
     * 3. If no items can be upgraded, the API returns an error.
     *
     * @param request - ExecuteUpgradeRequest
     *
     * @returns ExecuteUpgradeResponse
     *
     * @param ExecuteUpgradeRequest $request
     *
     * @return ExecuteUpgradeResponse
     */
    public function executeUpgrade($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeUpgradeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of an alert.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetAlertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertResponse
     *
     * @param GetAlertRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetAlertResponse
     */
    public function getAlertWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertUuid) {
            @$body['AlertUuid'] = $request->alertUuid;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAlert',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAlertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an alert.
     *
     * @remarks
     * The JsonConfig request parameter is a highly complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetAlertRequest
     *
     * @returns GetAlertResponse
     *
     * @param GetAlertRequest $request
     *
     * @return GetAlertResponse
     */
    public function getAlert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAlertWithOptions($request, $runtime);
    }

    /**
     * Retrieves the automatic disposal configuration for users.
     *
     * @remarks
     * The request parameter JsonConfig is a highly complex JSON configuration. To simplify this, we provide a utility class for specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetAutoDisposeConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoDisposeConfigResponse
     *
     * @param GetAutoDisposeConfigRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetAutoDisposeConfigResponse
     */
    public function getAutoDisposeConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productCode) {
            @$body['ProductCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAutoDisposeConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAutoDisposeConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the automatic disposal configuration for users.
     *
     * @remarks
     * The request parameter JsonConfig is a highly complex JSON configuration. To simplify this, we provide a utility class for specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetAutoDisposeConfigRequest
     *
     * @returns GetAutoDisposeConfigResponse
     *
     * @param GetAutoDisposeConfigRequest $request
     *
     * @return GetAutoDisposeConfigResponse
     */
    public function getAutoDisposeConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAutoDisposeConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the metadata, status, configuration, and historical summary of a specified security operations agent session.
     *
     * @remarks
     * Queries a specified security operations agent session.
     *
     * @param request - GetCopilotConversationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCopilotConversationResponse
     *
     * @param GetCopilotConversationRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetCopilotConversationResponse
     */
    public function getCopilotConversationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCopilotConversation',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCopilotConversationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metadata, status, configuration, and historical summary of a specified security operations agent session.
     *
     * @remarks
     * Queries a specified security operations agent session.
     *
     * @param request - GetCopilotConversationRequest
     *
     * @returns GetCopilotConversationResponse
     *
     * @param GetCopilotConversationRequest $request
     *
     * @return GetCopilotConversationResponse
     */
    public function getCopilotConversation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCopilotConversationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the status of a security operations agent conversation turn.
     *
     * @remarks
     * Queries a specified security operations agent conversation turn. Before calling this operation, call CreateCopilotConversation to create a session and obtain the ConversationId, and then call CreateCopilotChat to initiate a conversation and obtain the TurnId.
     *
     * @param request - GetCopilotTurnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCopilotTurnResponse
     *
     * @param GetCopilotTurnRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetCopilotTurnResponse
     */
    public function getCopilotTurnWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        if (null !== $request->turnId) {
            @$body['TurnId'] = $request->turnId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCopilotTurn',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCopilotTurnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the status of a security operations agent conversation turn.
     *
     * @remarks
     * Queries a specified security operations agent conversation turn. Before calling this operation, call CreateCopilotConversation to create a session and obtain the ConversationId, and then call CreateCopilotChat to initiate a conversation and obtain the TurnId.
     *
     * @param request - GetCopilotTurnRequest
     *
     * @returns GetCopilotTurnResponse
     *
     * @param GetCopilotTurnRequest $request
     *
     * @return GetCopilotTurnResponse
     */
    public function getCopilotTurn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCopilotTurnWithOptions($request, $runtime);
    }

    /**
     * Queries the details of the security operations agent conversation turn based on the conversation ID and client message ID.
     *
     * @remarks
     * Queries the security operations agent conversation turn based on the client message ID. Before calling this operation, call CreateCopilotConversation to create a conversation and then call CreateCopilotChat to initiate the conversation. The ClientMessageId is specified by the client when initiating the conversation.
     *
     * @param request - GetCopilotTurnByClientMessageIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCopilotTurnByClientMessageIdResponse
     *
     * @param GetCopilotTurnByClientMessageIdRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetCopilotTurnByClientMessageIdResponse
     */
    public function getCopilotTurnByClientMessageIdWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientMessageId) {
            @$body['ClientMessageId'] = $request->clientMessageId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCopilotTurnByClientMessageId',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCopilotTurnByClientMessageIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of the security operations agent conversation turn based on the conversation ID and client message ID.
     *
     * @remarks
     * Queries the security operations agent conversation turn based on the client message ID. Before calling this operation, call CreateCopilotConversation to create a conversation and then call CreateCopilotChat to initiate the conversation. The ClientMessageId is specified by the client when initiating the conversation.
     *
     * @param request - GetCopilotTurnByClientMessageIdRequest
     *
     * @returns GetCopilotTurnByClientMessageIdResponse
     *
     * @param GetCopilotTurnByClientMessageIdRequest $request
     *
     * @return GetCopilotTurnByClientMessageIdResponse
     */
    public function getCopilotTurnByClientMessageId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCopilotTurnByClientMessageIdWithOptions($request, $runtime);
    }

    /**
     * Retrieves the data batch ingestion configuration.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration string. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetDataBatchIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataBatchIngestionResponse
     *
     * @param GetDataBatchIngestionRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetDataBatchIngestionResponse
     */
    public function getDataBatchIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDataBatchIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataBatchIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the data batch ingestion configuration.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration string. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetDataBatchIngestionRequest
     *
     * @returns GetDataBatchIngestionResponse
     *
     * @param GetDataBatchIngestionRequest $request
     *
     * @return GetDataBatchIngestionResponse
     */
    public function getDataBatchIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataBatchIngestionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a data connector.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - GetDataConnectorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataConnectorResponse
     *
     * @param GetDataConnectorRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetDataConnectorResponse
     */
    public function getDataConnectorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataConnectorId) {
            @$body['DataConnectorId'] = $request->dataConnectorId;
        }

        if (null !== $request->dataConnectorName) {
            @$body['DataConnectorName'] = $request->dataConnectorName;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDataConnector',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a data connector.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - GetDataConnectorRequest
     *
     * @returns GetDataConnectorResponse
     *
     * @param GetDataConnectorRequest $request
     *
     * @return GetDataConnectorResponse
     */
    public function getDataConnector($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataConnectorWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a data ingestion.
     *
     * @remarks
     * Queries the details of a data ingestion based on the data ingestion ID.
     *
     * @param request - GetDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataIngestionResponse
     *
     * @param GetDataIngestionRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetDataIngestionResponse
     */
    public function getDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionId) {
            @$body['DataIngestionId'] = $request->dataIngestionId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a data ingestion.
     *
     * @remarks
     * Queries the details of a data ingestion based on the data ingestion ID.
     *
     * @param request - GetDataIngestionRequest
     *
     * @returns GetDataIngestionResponse
     *
     * @param GetDataIngestionRequest $request
     *
     * @return GetDataIngestionResponse
     */
    public function getDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of user logs in log management.
     *
     * @remarks
     * Queries the log storage region, project, capacity, Logstore, and multi-account delivery settings of the current account. Before updating the multi-account configuration, read Data.DeliverySettings.ConfigurationVersion and TargetProject, and pass them to the write API as is. The capacity is measured in GB, and the TTL is measured in days. The account UID in DeliverySettings is a string. If reading optional delivery settings fails, the cause is returned in DeliverySettingsError, and other storage information is still returned.
     *
     * @param request - GetDataStorageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataStorageResponse
     *
     * @param GetDataStorageRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetDataStorageResponse
     */
    public function getDataStorageWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->withAutoKeyDetect) {
            @$body['WithAutoKeyDetect'] = $request->withAutoKeyDetect;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDataStorage',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of user logs in log management.
     *
     * @remarks
     * Queries the log storage region, project, capacity, Logstore, and multi-account delivery settings of the current account. Before updating the multi-account configuration, read Data.DeliverySettings.ConfigurationVersion and TargetProject, and pass them to the write API as is. The capacity is measured in GB, and the TTL is measured in days. The account UID in DeliverySettings is a string. If reading optional delivery settings fails, the cause is returned in DeliverySettingsError, and other storage information is still returned.
     *
     * @param request - GetDataStorageRequest
     *
     * @returns GetDataStorageResponse
     *
     * @param GetDataStorageRequest $request
     *
     * @return GetDataStorageResponse
     */
    public function getDataStorage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataStorageWithOptions($request, $runtime);
    }

    /**
     * Retrieves the counts of detection rules.
     *
     * @param request - GetDetectionStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDetectionStatisticResponse
     *
     * @param GetDetectionStatisticRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetDetectionStatisticResponse
     */
    public function getDetectionStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDetectionStatistic',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDetectionStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the counts of detection rules.
     *
     * @param request - GetDetectionStatisticRequest
     *
     * @returns GetDetectionStatisticResponse
     *
     * @param GetDetectionStatisticRequest $request
     *
     * @return GetDetectionStatisticResponse
     */
    public function getDetectionStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDetectionStatisticWithOptions($request, $runtime);
    }

    /**
     * Queries the progress of an export task.
     *
     * @param request - GetExportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetExportTaskResponse
     *
     * @param GetExportTaskRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetExportTaskResponse
     */
    public function getExportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->exportId) {
            @$body['ExportId'] = $request->exportId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetExportTask',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetExportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the progress of an export task.
     *
     * @param request - GetExportTaskRequest
     *
     * @returns GetExportTaskResponse
     *
     * @param GetExportTaskRequest $request
     *
     * @return GetExportTaskResponse
     */
    public function getExportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getExportTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the global configuration value of the current account by configuration item name.
     *
     * @remarks
     * To modify a configuration, first read the current configuration value, confirm the fields to modify, and then call UpdateGlobalConfig.
     *
     * @param request - GetGlobalConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGlobalConfigResponse
     *
     * @param GetGlobalConfigRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetGlobalConfigResponse
     */
    public function getGlobalConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->globalConfigName) {
            @$body['GlobalConfigName'] = $request->globalConfigName;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetGlobalConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetGlobalConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the global configuration value of the current account by configuration item name.
     *
     * @remarks
     * To modify a configuration, first read the current configuration value, confirm the fields to modify, and then call UpdateGlobalConfig.
     *
     * @param request - GetGlobalConfigRequest
     *
     * @returns GetGlobalConfigResponse
     *
     * @param GetGlobalConfigRequest $request
     *
     * @return GetGlobalConfigResponse
     */
    public function getGlobalConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getGlobalConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of an event.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetIncidentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIncidentResponse
     *
     * @param GetIncidentRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetIncidentResponse
     */
    public function getIncidentWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->incidentUuid) {
            @$body['IncidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetIncident',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIncidentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an event.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetIncidentRequest
     *
     * @returns GetIncidentResponse
     *
     * @param GetIncidentRequest $request
     *
     * @return GetIncidentResponse
     */
    public function getIncident($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIncidentWithOptions($request, $runtime);
    }

    /**
     * Queries the AI investigation details of a specified event, including the report identifiers, investigation time, judgment category, summary, conclusion, and report content.
     *
     * @remarks
     * Queries the generated AI investigation results for a specified event. You can first call ListIncidentInvestigations to obtain the report ID or display ID, and then call this operation to query the details.
     * The query priority is as follows:
     * 1. If IncidentInvestigationId is specified, the query is performed by report ID.
     * 2. If the report ID is not specified but IncidentInvestigationDisplayId is specified, the query is performed by display ID.
     * 3. If neither identifier is specified, the most recent successfully completed investigation result for the event corresponding to IncidentUuid is returned, sorted in descending order by investigation end time.
     * If no matching investigation record is found, IncidentInvestigation is empty.
     * IncidentInvestigationStatus indicates the judgment category in the report. Both IncidentInvestigationReport and IncidentInvestigationOutput are JSON-formatted strings. You must parse them in JSON format before using their fields. Internal fields may change with report versions, and callers must be compatible with missing fields. The examples show only part of the report content.
     *
     * @param request - GetIncidentInvestigationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIncidentInvestigationResponse
     *
     * @param GetIncidentInvestigationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetIncidentInvestigationResponse
     */
    public function getIncidentInvestigationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->incidentInvestigationDisplayId) {
            @$body['IncidentInvestigationDisplayId'] = $request->incidentInvestigationDisplayId;
        }

        if (null !== $request->incidentInvestigationId) {
            @$body['IncidentInvestigationId'] = $request->incidentInvestigationId;
        }

        if (null !== $request->incidentUuid) {
            @$body['IncidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetIncidentInvestigation',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIncidentInvestigationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the AI investigation details of a specified event, including the report identifiers, investigation time, judgment category, summary, conclusion, and report content.
     *
     * @remarks
     * Queries the generated AI investigation results for a specified event. You can first call ListIncidentInvestigations to obtain the report ID or display ID, and then call this operation to query the details.
     * The query priority is as follows:
     * 1. If IncidentInvestigationId is specified, the query is performed by report ID.
     * 2. If the report ID is not specified but IncidentInvestigationDisplayId is specified, the query is performed by display ID.
     * 3. If neither identifier is specified, the most recent successfully completed investigation result for the event corresponding to IncidentUuid is returned, sorted in descending order by investigation end time.
     * If no matching investigation record is found, IncidentInvestigation is empty.
     * IncidentInvestigationStatus indicates the judgment category in the report. Both IncidentInvestigationReport and IncidentInvestigationOutput are JSON-formatted strings. You must parse them in JSON format before using their fields. Internal fields may change with report versions, and callers must be compatible with missing fields. The examples show only part of the report content.
     *
     * @param request - GetIncidentInvestigationRequest
     *
     * @returns GetIncidentInvestigationResponse
     *
     * @param GetIncidentInvestigationRequest $request
     *
     * @return GetIncidentInvestigationResponse
     */
    public function getIncidentInvestigation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIncidentInvestigationWithOptions($request, $runtime);
    }

    /**
     * Retrieves log credentials.
     *
     * @remarks
     * The JsonConfig request parameter contains highly complex JSON configurations. We provide a supporting utility class to assist with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetLogTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogTicketResponse
     *
     * @param GetLogTicketRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetLogTicketResponse
     */
    public function getLogTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetLogTicket',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetLogTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves log credentials.
     *
     * @remarks
     * The JsonConfig request parameter contains highly complex JSON configurations. We provide a supporting utility class to assist with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetLogTicketRequest
     *
     * @returns GetLogTicketResponse
     *
     * @param GetLogTicketRequest $request
     *
     * @return GetLogTicketResponse
     */
    public function getLogTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getLogTicketWithOptions($request, $runtime);
    }

    /**
     * Retrieves normalization rule information.
     *
     * @remarks
     * The request parameter JsonConfig involves highly complex JSON configurations. To help you configure it, we provide a utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNormalizationRuleResponse
     *
     * @param GetNormalizationRuleRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetNormalizationRuleResponse
     */
    public function getNormalizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetNormalizationRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNormalizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves normalization rule information.
     *
     * @remarks
     * The request parameter JsonConfig involves highly complex JSON configurations. To help you configure it, we provide a utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationRuleRequest
     *
     * @returns GetNormalizationRuleResponse
     *
     * @param GetNormalizationRuleRequest $request
     *
     * @return GetNormalizationRuleResponse
     */
    public function getNormalizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNormalizationRuleWithOptions($request, $runtime);
    }

    /**
     * Retrieves the version information of a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON Configurations. To help you configure it, we provide a supporting utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationRuleVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNormalizationRuleVersionResponse
     *
     * @param GetNormalizationRuleVersionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetNormalizationRuleVersionResponse
     */
    public function getNormalizationRuleVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationRuleVersion) {
            @$body['NormalizationRuleVersion'] = $request->normalizationRuleVersion;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetNormalizationRuleVersion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNormalizationRuleVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the version information of a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON Configurations. To help you configure it, we provide a supporting utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationRuleVersionRequest
     *
     * @returns GetNormalizationRuleVersionResponse
     *
     * @param GetNormalizationRuleVersionRequest $request
     *
     * @return GetNormalizationRuleVersionResponse
     */
    public function getNormalizationRuleVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNormalizationRuleVersionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the normalized schema.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationSchemaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNormalizationSchemaResponse
     *
     * @param GetNormalizationSchemaRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetNormalizationSchemaResponse
     */
    public function getNormalizationSchemaWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetNormalizationSchema',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNormalizationSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the normalized schema.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetNormalizationSchemaRequest
     *
     * @returns GetNormalizationSchemaResponse
     *
     * @param GetNormalizationSchemaRequest $request
     *
     * @return GetNormalizationSchemaResponse
     */
    public function getNormalizationSchema($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNormalizationSchemaWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of resources required to configure data ingestion based on the resource type and query conditions.
     *
     * @remarks
     * For example, set RemoteConfigType to oss_regions to retrieve the list of OSS regions, and then set it to oss_buckets and specify the target region in RemoteConfigParameter to query the buckets in that region.
     *
     * @param request - GetRemoteConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRemoteConfigResponse
     *
     * @param GetRemoteConfigRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetRemoteConfigResponse
     */
    public function getRemoteConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->remoteConfigParameter) {
            @$body['RemoteConfigParameter'] = $request->remoteConfigParameter;
        }

        if (null !== $request->remoteConfigType) {
            @$body['RemoteConfigType'] = $request->remoteConfigType;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetRemoteConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRemoteConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of resources required to configure data ingestion based on the resource type and query conditions.
     *
     * @remarks
     * For example, set RemoteConfigType to oss_regions to retrieve the list of OSS regions, and then set it to oss_buckets and specify the target region in RemoteConfigParameter to query the buckets in that region.
     *
     * @param request - GetRemoteConfigRequest
     *
     * @returns GetRemoteConfigResponse
     *
     * @param GetRemoteConfigRequest $request
     *
     * @return GetRemoteConfigResponse
     */
    public function getRemoteConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRemoteConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves the count of automated response rules.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time range.
     *
     * @param request - GetResponseRuleStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResponseRuleStatisticResponse
     *
     * @param GetResponseRuleStatisticRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetResponseRuleStatisticResponse
     */
    public function getResponseRuleStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetResponseRuleStatistic',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetResponseRuleStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the count of automated response rules.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time range.
     *
     * @param request - GetResponseRuleStatisticRequest
     *
     * @returns GetResponseRuleStatisticResponse
     *
     * @param GetResponseRuleStatisticRequest $request
     *
     * @return GetResponseRuleStatisticResponse
     */
    public function getResponseRuleStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getResponseRuleStatisticWithOptions($request, $runtime);
    }

    /**
     * Retrieves user information.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetUserConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserConfigResponse
     *
     * @param GetUserConfigRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetUserConfigResponse
     */
    public function getUserConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves user information.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - GetUserConfigRequest
     *
     * @returns GetUserConfigResponse
     *
     * @param GetUserConfigRequest $request
     *
     * @return GetUserConfigResponse
     */
    public function getUserConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of alert groups.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a supporting utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListAlertAggregationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertAggregationsResponse
     *
     * @param ListAlertAggregationsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListAlertAggregationsResponse
     */
    public function listAlertAggregationsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->aggregationType) {
            @$body['AggregationType'] = $request->aggregationType;
        }

        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryCondition) {
            @$body['QueryCondition'] = $request->queryCondition;
        }

        if (null !== $request->queryViewId) {
            @$body['QueryViewId'] = $request->queryViewId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAlertAggregations',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAlertAggregationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of alert groups.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a supporting utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListAlertAggregationsRequest
     *
     * @returns ListAlertAggregationsResponse
     *
     * @param ListAlertAggregationsRequest $request
     *
     * @return ListAlertAggregationsResponse
     */
    public function listAlertAggregations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAlertAggregationsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of alerts.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON Configurations. We provide a utility class with configuration examples to help you get started. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     * ### Before you begin
     * Before invoking this operation, ensure that Cloud SIEM storage resources (the alert-record Logstore in the Simple Log Service project) are activated. Invoke GetDataStorage to check the storage status. If storage is not activated, purchase SIEM storage first. Otherwise, the invocation will fail.
     *
     * @param request - ListAlertsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertsResponse
     *
     * @param ListAlertsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListAlertsResponse
     */
    public function listAlertsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertLevel) {
            @$body['AlertLevel'] = $request->alertLevel;
        }

        if (null !== $request->alertUuid) {
            @$body['AlertUuid'] = $request->alertUuid;
        }

        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderFieldName) {
            @$body['OrderFieldName'] = $request->orderFieldName;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryCondition) {
            @$body['QueryCondition'] = $request->queryCondition;
        }

        if (null !== $request->queryViewId) {
            @$body['QueryViewId'] = $request->queryViewId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAlerts',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAlertsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of alerts.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON Configurations. We provide a utility class with configuration examples to help you get started. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     * ### Before you begin
     * Before invoking this operation, ensure that Cloud SIEM storage resources (the alert-record Logstore in the Simple Log Service project) are activated. Invoke GetDataStorage to check the storage status. If storage is not activated, purchase SIEM storage first. Otherwise, the invocation will fail.
     *
     * @param request - ListAlertsRequest
     *
     * @returns ListAlertsResponse
     *
     * @param ListAlertsRequest $request
     *
     * @return ListAlertsResponse
     */
    public function listAlerts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAlertsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of AI decision-making entities.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time range.
     *
     * @param tmpReq - ListAutoDisposeEntitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoDisposeEntitiesResponse
     *
     * @param ListAutoDisposeEntitiesRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ListAutoDisposeEntitiesResponse
     */
    public function listAutoDisposeEntitiesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAutoDisposeEntitiesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->autoDisposeRecordIds) {
            $request->autoDisposeRecordIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->autoDisposeRecordIds, 'AutoDisposeRecordIds', 'simple');
        }

        $body = [];
        if (null !== $request->autoDisposeRecordIdsShrink) {
            @$body['AutoDisposeRecordIds'] = $request->autoDisposeRecordIdsShrink;
        }

        if (null !== $request->currentPage) {
            @$body['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAutoDisposeEntities',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAutoDisposeEntitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of AI decision-making entities.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time range.
     *
     * @param request - ListAutoDisposeEntitiesRequest
     *
     * @returns ListAutoDisposeEntitiesResponse
     *
     * @param ListAutoDisposeEntitiesRequest $request
     *
     * @return ListAutoDisposeEntitiesResponse
     */
    public function listAutoDisposeEntities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAutoDisposeEntitiesWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query to retrieve persisted visible messages in a specified security operations agent session, allowing control over the sorting direction during paging.
     *
     * @remarks
     * Queries the message list of a specified security operations agent conversation.
     *
     * @param request - ListCopilotMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCopilotMessagesResponse
     *
     * @param ListCopilotMessagesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListCopilotMessagesResponse
     */
    public function listCopilotMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->ascending) {
            @$body['Ascending'] = $request->ascending;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListCopilotMessages',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCopilotMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve persisted visible messages in a specified security operations agent session, allowing control over the sorting direction during paging.
     *
     * @remarks
     * Queries the message list of a specified security operations agent conversation.
     *
     * @param request - ListCopilotMessagesRequest
     *
     * @returns ListCopilotMessagesResponse
     *
     * @param ListCopilotMessagesRequest $request
     *
     * @return ListCopilotMessagesResponse
     */
    public function listCopilotMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCopilotMessagesWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to retrieve data connectors.
     *
     * @param tmpReq - ListDataConnectorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataConnectorsResponse
     *
     * @param ListDataConnectorsRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListDataConnectorsResponse
     */
    public function listDataConnectorsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataConnectorsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataConnectorIds) {
            $request->dataConnectorIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataConnectorIds, 'DataConnectorIds', 'json');
        }

        $body = [];
        if (null !== $request->dataConnectorIdsShrink) {
            @$body['DataConnectorIds'] = $request->dataConnectorIdsShrink;
        }

        if (null !== $request->dataConnectorName) {
            @$body['DataConnectorName'] = $request->dataConnectorName;
        }

        if (null !== $request->dataConnectorStatus) {
            @$body['DataConnectorStatus'] = $request->dataConnectorStatus;
        }

        if (null !== $request->dataConnectorType) {
            @$body['DataConnectorType'] = $request->dataConnectorType;
        }

        if (null !== $request->destDataSourceId) {
            @$body['DestDataSourceId'] = $request->destDataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->orderType) {
            @$body['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->slsIngestionJobName) {
            @$body['SlsIngestionJobName'] = $request->slsIngestionJobName;
        }

        if (null !== $request->srcDataType) {
            @$body['SrcDataType'] = $request->srcDataType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataConnectors',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataConnectorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve data connectors.
     *
     * @param request - ListDataConnectorsRequest
     *
     * @returns ListDataConnectorsResponse
     *
     * @param ListDataConnectorsRequest $request
     *
     * @return ListDataConnectorsResponse
     */
    public function listDataConnectors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataConnectorsWithOptions($request, $runtime);
    }

    /**
     * Queries data ingestion templates.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - ListDataIngestionTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataIngestionTemplatesResponse
     *
     * @param ListDataIngestionTemplatesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListDataIngestionTemplatesResponse
     */
    public function listDataIngestionTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionTemplateStatus) {
            @$body['DataIngestionTemplateStatus'] = $request->dataIngestionTemplateStatus;
        }

        if (null !== $request->dataSourceTemplateIds) {
            @$body['DataSourceTemplateIds'] = $request->dataSourceTemplateIds;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataIngestionTemplates',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataIngestionTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries data ingestion templates.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - ListDataIngestionTemplatesRequest
     *
     * @returns ListDataIngestionTemplatesResponse
     *
     * @param ListDataIngestionTemplatesRequest $request
     *
     * @return ListDataIngestionTemplatesResponse
     */
    public function listDataIngestionTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataIngestionTemplatesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of data ingestion policies.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param tmpReq - ListDataIngestionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataIngestionsResponse
     *
     * @param ListDataIngestionsRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListDataIngestionsResponse
     */
    public function listDataIngestionsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataIngestionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataIngestionIds) {
            $request->dataIngestionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataIngestionIds, 'DataIngestionIds', 'simple');
        }

        if (null !== $tmpReq->dataIngestionTemplateIds) {
            $request->dataIngestionTemplateIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataIngestionTemplateIds, 'DataIngestionTemplateIds', 'simple');
        }

        if (null !== $tmpReq->normalizationSchemaIds) {
            $request->normalizationSchemaIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->normalizationSchemaIds, 'NormalizationSchemaIds', 'simple');
        }

        $body = [];
        if (null !== $request->dataIngestionIdsShrink) {
            @$body['DataIngestionIds'] = $request->dataIngestionIdsShrink;
        }

        if (null !== $request->dataIngestionStatus) {
            @$body['DataIngestionStatus'] = $request->dataIngestionStatus;
        }

        if (null !== $request->dataIngestionTemplateIdsShrink) {
            @$body['DataIngestionTemplateIds'] = $request->dataIngestionTemplateIdsShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationSchemaIdsShrink) {
            @$body['NormalizationSchemaIds'] = $request->normalizationSchemaIdsShrink;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataIngestions',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataIngestionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of data ingestion policies.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - ListDataIngestionsRequest
     *
     * @returns ListDataIngestionsResponse
     *
     * @param ListDataIngestionsRequest $request
     *
     * @return ListDataIngestionsResponse
     */
    public function listDataIngestions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataIngestionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of dataset records.
     *
     * @param request - ListDataSetRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataSetRecordsResponse
     *
     * @param ListDataSetRecordsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListDataSetRecordsResponse
     */
    public function listDataSetRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetRecordId) {
            @$body['DataSetRecordId'] = $request->dataSetRecordId;
        }

        if (null !== $request->filter) {
            @$body['Filter'] = $request->filter;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$body['Order'] = $request->order;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataSetRecords',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataSetRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of dataset records.
     *
     * @param request - ListDataSetRecordsRequest
     *
     * @returns ListDataSetRecordsResponse
     *
     * @param ListDataSetRecordsRequest $request
     *
     * @return ListDataSetRecordsResponse
     */
    public function listDataSetRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataSetRecordsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of data sets.
     *
     * @param tmpReq - ListDataSetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataSetsResponse
     *
     * @param ListDataSetsRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ListDataSetsResponse
     */
    public function listDataSetsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataSetsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataSetIds) {
            $request->dataSetIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSetIds, 'DataSetIds', 'simple');
        }

        $body = [];
        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetIdsShrink) {
            @$body['DataSetIds'] = $request->dataSetIdsShrink;
        }

        if (null !== $request->dataSetName) {
            @$body['DataSetName'] = $request->dataSetName;
        }

        if (null !== $request->dataSetStatus) {
            @$body['DataSetStatus'] = $request->dataSetStatus;
        }

        if (null !== $request->dataSetType) {
            @$body['DataSetType'] = $request->dataSetType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderFieldName) {
            @$body['OrderFieldName'] = $request->orderFieldName;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataSets',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataSetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of data sets.
     *
     * @param request - ListDataSetsRequest
     *
     * @returns ListDataSetsResponse
     *
     * @param ListDataSetsRequest $request
     *
     * @return ListDataSetsResponse
     */
    public function listDataSets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataSetsWithOptions($request, $runtime);
    }

    /**
     * Queries datasource templates.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param tmpReq - ListDataSourceTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataSourceTemplatesResponse
     *
     * @param ListDataSourceTemplatesRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ListDataSourceTemplatesResponse
     */
    public function listDataSourceTemplatesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataSourceTemplatesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataSourceTemplateIds) {
            $request->dataSourceTemplateIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSourceTemplateIds, 'DataSourceTemplateIds', 'simple');
        }

        $body = [];
        if (null !== $request->dataSourceTemplateIdsShrink) {
            @$body['DataSourceTemplateIds'] = $request->dataSourceTemplateIdsShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataSourceTemplates',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataSourceTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries datasource templates.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - ListDataSourceTemplatesRequest
     *
     * @returns ListDataSourceTemplatesResponse
     *
     * @param ListDataSourceTemplatesRequest $request
     *
     * @return ListDataSourceTemplatesResponse
     */
    public function listDataSourceTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataSourceTemplatesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of data sources.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param tmpReq - ListDataSourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataSourcesResponse
     *
     * @param ListDataSourcesRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ListDataSourcesResponse
     */
    public function listDataSourcesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataSourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataSourceIds) {
            $request->dataSourceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSourceIds, 'DataSourceIds', 'simple');
        }

        if (null !== $tmpReq->dataSourceTemplateIds) {
            $request->dataSourceTemplateIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSourceTemplateIds, 'DataSourceTemplateIds', 'simple');
        }

        if (null !== $tmpReq->logUserIds) {
            $request->logUserIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->logUserIds, 'LogUserIds', 'simple');
        }

        $body = [];
        if (null !== $request->dataSourceFrom) {
            @$body['DataSourceFrom'] = $request->dataSourceFrom;
        }

        if (null !== $request->dataSourceIdsShrink) {
            @$body['DataSourceIds'] = $request->dataSourceIdsShrink;
        }

        if (null !== $request->dataSourceName) {
            @$body['DataSourceName'] = $request->dataSourceName;
        }

        if (null !== $request->dataSourceStatus) {
            @$body['DataSourceStatus'] = $request->dataSourceStatus;
        }

        if (null !== $request->dataSourceStoreStatus) {
            @$body['DataSourceStoreStatus'] = $request->dataSourceStoreStatus;
        }

        if (null !== $request->dataSourceTemplateIdsShrink) {
            @$body['DataSourceTemplateIds'] = $request->dataSourceTemplateIdsShrink;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserIdsShrink) {
            @$body['LogUserIds'] = $request->logUserIdsShrink;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$body['Order'] = $request->order;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDataSources',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataSourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of data sources.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - ListDataSourcesRequest
     *
     * @returns ListDataSourcesResponse
     *
     * @param ListDataSourcesRequest $request
     *
     * @return ListDataSourcesResponse
     */
    public function listDataSources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataSourcesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of detection rules.
     *
     * @remarks
     * Notifications are subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param tmpReq - ListDetectionRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDetectionRulesResponse
     *
     * @param ListDetectionRulesRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListDetectionRulesResponse
     */
    public function listDetectionRulesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDetectionRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->detectionRuleIds) {
            $request->detectionRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->detectionRuleIds, 'DetectionRuleIds', 'simple');
        }

        if (null !== $tmpReq->logSchemaIds) {
            $request->logSchemaIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->logSchemaIds, 'LogSchemaIds', 'json');
        }

        $body = [];
        if (null !== $request->alertAttCk) {
            @$body['AlertAttCk'] = $request->alertAttCk;
        }

        if (null !== $request->alertLevel) {
            @$body['AlertLevel'] = $request->alertLevel;
        }

        if (null !== $request->alertTacticId) {
            @$body['AlertTacticId'] = $request->alertTacticId;
        }

        if (null !== $request->alertType) {
            @$body['AlertType'] = $request->alertType;
        }

        if (null !== $request->detectionExpressionType) {
            @$body['DetectionExpressionType'] = $request->detectionExpressionType;
        }

        if (null !== $request->detectionRuleId) {
            @$body['DetectionRuleId'] = $request->detectionRuleId;
        }

        if (null !== $request->detectionRuleIdsShrink) {
            @$body['DetectionRuleIds'] = $request->detectionRuleIdsShrink;
        }

        if (null !== $request->detectionRuleName) {
            @$body['DetectionRuleName'] = $request->detectionRuleName;
        }

        if (null !== $request->detectionRuleStatus) {
            @$body['DetectionRuleStatus'] = $request->detectionRuleStatus;
        }

        if (null !== $request->detectionRuleType) {
            @$body['DetectionRuleType'] = $request->detectionRuleType;
        }

        if (null !== $request->incidentAggregationType) {
            @$body['IncidentAggregationType'] = $request->incidentAggregationType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logCategoryId) {
            @$body['LogCategoryId'] = $request->logCategoryId;
        }

        if (null !== $request->logSchemaId) {
            @$body['LogSchemaId'] = $request->logSchemaId;
        }

        if (null !== $request->logSchemaIdsShrink) {
            @$body['LogSchemaIds'] = $request->logSchemaIdsShrink;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderFieldName) {
            @$body['OrderFieldName'] = $request->orderFieldName;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDetectionRules',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDetectionRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of detection rules.
     *
     * @remarks
     * Notifications are subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - ListDetectionRulesRequest
     *
     * @returns ListDetectionRulesResponse
     *
     * @param ListDetectionRulesRequest $request
     *
     * @return ListDetectionRulesResponse
     */
    public function listDetectionRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDetectionRulesWithOptions($request, $runtime);
    }

    /**
     * Queries the successfully completed AI investigation records for a specified incident, including the investigation time, evaluation category, summary, and conclusion.
     *
     * @remarks
     * The investigation records are sorted in descending order of execution end time, and a maximum of the latest 100 records are returned. The current query does not use page numbers or pagination tokens for pagination.
     *
     * @param request - ListIncidentInvestigationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentInvestigationsResponse
     *
     * @param ListIncidentInvestigationsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListIncidentInvestigationsResponse
     */
    public function listIncidentInvestigationsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->incidentUuid) {
            @$body['IncidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListIncidentInvestigations',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentInvestigationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the successfully completed AI investigation records for a specified incident, including the investigation time, evaluation category, summary, and conclusion.
     *
     * @remarks
     * The investigation records are sorted in descending order of execution end time, and a maximum of the latest 100 records are returned. The current query does not use page numbers or pagination tokens for pagination.
     *
     * @param request - ListIncidentInvestigationsRequest
     *
     * @returns ListIncidentInvestigationsResponse
     *
     * @param ListIncidentInvestigationsRequest $request
     *
     * @return ListIncidentInvestigationsResponse
     */
    public function listIncidentInvestigations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentInvestigationsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of events.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param tmpReq - ListIncidentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ListIncidentsResponse
     */
    public function listIncidentsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListIncidentsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->incidentUuids) {
            $request->incidentUuidsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->incidentUuids, 'IncidentUuids', 'simple');
        }

        $query = [];
        if (null !== $request->incidentName) {
            @$query['IncidentName'] = $request->incidentName;
        }

        if (null !== $request->incidentUuidsShrink) {
            @$query['IncidentUuids'] = $request->incidentUuidsShrink;
        }

        $body = [];
        if (null !== $request->alertUuid) {
            @$body['AlertUuid'] = $request->alertUuid;
        }

        if (null !== $request->detectionRuleIds) {
            @$body['DetectionRuleIds'] = $request->detectionRuleIds;
        }

        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->flow) {
            @$body['Flow'] = $request->flow;
        }

        if (null !== $request->incidentStatus) {
            @$body['IncidentStatus'] = $request->incidentStatus;
        }

        if (null !== $request->incidentStatusList) {
            @$body['IncidentStatusList'] = $request->incidentStatusList;
        }

        if (null !== $request->incidentTags) {
            @$body['IncidentTags'] = $request->incidentTags;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderFieldName) {
            @$body['OrderFieldName'] = $request->orderFieldName;
        }

        if (null !== $request->owners) {
            @$body['Owners'] = $request->owners;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->relateAssetId) {
            @$body['RelateAssetId'] = $request->relateAssetId;
        }

        if (null !== $request->relateEntityId) {
            @$body['RelateEntityId'] = $request->relateEntityId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->snapshotId) {
            @$body['SnapshotId'] = $request->snapshotId;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        if (null !== $request->threatLevel) {
            @$body['ThreatLevel'] = $request->threatLevel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListIncidents',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of events.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - ListIncidentsRequest
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $request
     *
     * @return ListIncidentsResponse
     */
    public function listIncidents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of log projects.
     *
     * @remarks
     * This operation retrieves a list of log projects associated with threat analysis.
     *
     * @param request - ListLogProjectsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogProjectsResponse
     *
     * @param ListLogProjectsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListLogProjectsResponse
     */
    public function listLogProjectsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListLogProjects',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListLogProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of log projects.
     *
     * @remarks
     * This operation retrieves a list of log projects associated with threat analysis.
     *
     * @param request - ListLogProjectsRequest
     *
     * @returns ListLogProjectsResponse
     *
     * @param ListLogProjectsRequest $request
     *
     * @return ListLogProjectsResponse
     */
    public function listLogProjects($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listLogProjectsWithOptions($request, $runtime);
    }

    /**
     * Retrieves all regions.
     *
     * @remarks
     * The request parameter JsonConfig involves complex JSON configurations. We provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListLogRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogRegionsResponse
     *
     * @param ListLogRegionsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListLogRegionsResponse
     */
    public function listLogRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListLogRegions',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListLogRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all regions.
     *
     * @remarks
     * The request parameter JsonConfig involves complex JSON configurations. We provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListLogRegionsRequest
     *
     * @returns ListLogRegionsResponse
     *
     * @param ListLogRegionsRequest $request
     *
     * @return ListLogRegionsResponse
     */
    public function listLogRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listLogRegionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of log stores.
     *
     * @remarks
     * Sending notifications is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - ListLogStoresRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogStoresResponse
     *
     * @param ListLogStoresRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListLogStoresResponse
     */
    public function listLogStoresWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListLogStores',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListLogStoresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of log stores.
     *
     * @remarks
     * Sending notifications is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - ListLogStoresRequest
     *
     * @returns ListLogStoresResponse
     *
     * @param ListLogStoresRequest $request
     *
     * @return ListLogStoresResponse
     */
    public function listLogStores($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listLogStoresWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of standardized categories.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param request - ListNormalizationCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationCategoriesResponse
     *
     * @param ListNormalizationCategoriesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListNormalizationCategoriesResponse
     */
    public function listNormalizationCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationCategoryType) {
            @$body['NormalizationCategoryType'] = $request->normalizationCategoryType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationCategories',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of standardized categories.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param request - ListNormalizationCategoriesRequest
     *
     * @returns ListNormalizationCategoriesResponse
     *
     * @param ListNormalizationCategoriesRequest $request
     *
     * @return ListNormalizationCategoriesResponse
     */
    public function listNormalizationCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationCategoriesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of normalization fields.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided for configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationFieldsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationFieldsResponse
     *
     * @param ListNormalizationFieldsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListNormalizationFieldsResponse
     */
    public function listNormalizationFieldsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationFieldSource) {
            @$body['NormalizationFieldSource'] = $request->normalizationFieldSource;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationFields',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationFieldsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of normalization fields.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided for configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationFieldsRequest
     *
     * @returns ListNormalizationFieldsResponse
     *
     * @param ListNormalizationFieldsRequest $request
     *
     * @return ListNormalizationFieldsResponse
     */
    public function listNormalizationFields($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationFieldsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of security capabilities associated with normalization rules.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - ListNormalizationRuleCapacitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationRuleCapacitiesResponse
     *
     * @param ListNormalizationRuleCapacitiesRequest $tmpReq
     * @param RuntimeOptions                         $runtime
     *
     * @return ListNormalizationRuleCapacitiesResponse
     */
    public function listNormalizationRuleCapacitiesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListNormalizationRuleCapacitiesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->normalizationRuleIds) {
            $request->normalizationRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->normalizationRuleIds, 'NormalizationRuleIds', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationRuleIdsShrink) {
            @$body['NormalizationRuleIds'] = $request->normalizationRuleIdsShrink;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationRuleCapacities',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationRuleCapacitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of security capabilities associated with normalization rules.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationRuleCapacitiesRequest
     *
     * @returns ListNormalizationRuleCapacitiesResponse
     *
     * @param ListNormalizationRuleCapacitiesRequest $request
     *
     * @return ListNormalizationRuleCapacitiesResponse
     */
    public function listNormalizationRuleCapacities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationRuleCapacitiesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of normalization rule versions.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationRuleVersionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationRuleVersionsResponse
     *
     * @param ListNormalizationRuleVersionsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListNormalizationRuleVersionsResponse
     */
    public function listNormalizationRuleVersionsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationRuleVersions',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationRuleVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of normalization rule versions.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationRuleVersionsRequest
     *
     * @returns ListNormalizationRuleVersionsResponse
     *
     * @param ListNormalizationRuleVersionsRequest $request
     *
     * @return ListNormalizationRuleVersionsResponse
     */
    public function listNormalizationRuleVersions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationRuleVersionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of normalization rules.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param tmpReq - ListNormalizationRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationRulesResponse
     *
     * @param ListNormalizationRulesRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ListNormalizationRulesResponse
     */
    public function listNormalizationRulesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListNormalizationRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->normalizationRuleIds) {
            $request->normalizationRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->normalizationRuleIds, 'NormalizationRuleIds', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationRuleIdsShrink) {
            @$body['NormalizationRuleIds'] = $request->normalizationRuleIdsShrink;
        }

        if (null !== $request->normalizationRuleName) {
            @$body['NormalizationRuleName'] = $request->normalizationRuleName;
        }

        if (null !== $request->normalizationRuleType) {
            @$body['NormalizationRuleType'] = $request->normalizationRuleType;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->orderType) {
            @$body['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationRules',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of normalization rules.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param request - ListNormalizationRulesRequest
     *
     * @returns ListNormalizationRulesResponse
     *
     * @param ListNormalizationRulesRequest $request
     *
     * @return ListNormalizationRulesResponse
     */
    public function listNormalizationRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationRulesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of normalization schemas.
     *
     * @remarks
     * The request parameter JsonConfig is a complex JSON configuration. To help with specific configuration examples, we provide a utility class. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationSchemasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationSchemasResponse
     *
     * @param ListNormalizationSchemasRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListNormalizationSchemasResponse
     */
    public function listNormalizationSchemasWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationFieldSource) {
            @$body['NormalizationFieldSource'] = $request->normalizationFieldSource;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationSchemas',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationSchemasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of normalization schemas.
     *
     * @remarks
     * The request parameter JsonConfig is a complex JSON configuration. To help with specific configuration examples, we provide a utility class. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationSchemasRequest
     *
     * @returns ListNormalizationSchemasResponse
     *
     * @param ListNormalizationSchemasRequest $request
     *
     * @return ListNormalizationSchemasResponse
     */
    public function listNormalizationSchemas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationSchemasWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of security domains.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class and configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationSecurityDomainsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNormalizationSecurityDomainsResponse
     *
     * @param ListNormalizationSecurityDomainsRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListNormalizationSecurityDomainsResponse
     */
    public function listNormalizationSecurityDomainsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNormalizationSecurityDomains',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNormalizationSecurityDomainsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of security domains.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class and configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListNormalizationSecurityDomainsRequest
     *
     * @returns ListNormalizationSecurityDomainsResponse
     *
     * @param ListNormalizationSecurityDomainsRequest $request
     *
     * @return ListNormalizationSecurityDomainsResponse
     */
    public function listNormalizationSecurityDomains($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNormalizationSecurityDomainsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of products.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a supporting utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - ListProductsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ListProductsResponse
     */
    public function listProductsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListProductsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->productIds) {
            $request->productIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->productIds, 'ProductIds', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->productIdsShrink) {
            @$body['ProductIds'] = $request->productIdsShrink;
        }

        if (null !== $request->productName) {
            @$body['ProductName'] = $request->productName;
        }

        if (null !== $request->productType) {
            @$body['ProductType'] = $request->productType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListProducts',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListProductsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of products.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. We provide a supporting utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListProductsRequest
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $request
     *
     * @return ListProductsResponse
     */
    public function listProducts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listProductsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of query views.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListQueryViewsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListQueryViewsResponse
     *
     * @param ListQueryViewsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListQueryViewsResponse
     */
    public function listQueryViewsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->queryViewScene) {
            @$body['QueryViewScene'] = $request->queryViewScene;
        }

        if (null !== $request->queryViewType) {
            @$body['QueryViewType'] = $request->queryViewType;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListQueryViews',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListQueryViewsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of query views.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. We provide a utility class with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListQueryViewsRequest
     *
     * @returns ListQueryViewsResponse
     *
     * @param ListQueryViewsRequest $request
     *
     * @return ListQueryViewsResponse
     */
    public function listQueryViews($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listQueryViewsWithOptions($request, $runtime);
    }

    /**
     * Queries the hit records and condition details of automatic response rules within a specified time period.
     *
     * @remarks
     * You can filter by alert or event ID, execution mode, and match result. If no logs are found, you cannot determine whether the rule was matched.
     * A match only indicates that the rule conditions were met. Check the handling records or playbook execution records to confirm whether the action was successful.
     *
     * @param request - ListResponseRuleExecutionLogsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResponseRuleExecutionLogsResponse
     *
     * @param ListResponseRuleExecutionLogsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListResponseRuleExecutionLogsResponse
     */
    public function listResponseRuleExecutionLogsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $body = [];
        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->executionMode) {
            @$body['ExecutionMode'] = $request->executionMode;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->matchResult) {
            @$body['MatchResult'] = $request->matchResult;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseRuleId) {
            @$body['ResponseRuleId'] = $request->responseRuleId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListResponseRuleExecutionLogs',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListResponseRuleExecutionLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the hit records and condition details of automatic response rules within a specified time period.
     *
     * @remarks
     * You can filter by alert or event ID, execution mode, and match result. If no logs are found, you cannot determine whether the rule was matched.
     * A match only indicates that the rule conditions were met. Check the handling records or playbook execution records to confirm whether the action was successful.
     *
     * @param request - ListResponseRuleExecutionLogsRequest
     *
     * @returns ListResponseRuleExecutionLogsResponse
     *
     * @param ListResponseRuleExecutionLogsRequest $request
     *
     * @return ListResponseRuleExecutionLogsResponse
     */
    public function listResponseRuleExecutionLogs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listResponseRuleExecutionLogsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of fields for automated response rules.
     *
     * @remarks
     * Notifications are subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - ListResponseRuleFieldsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResponseRuleFieldsResponse
     *
     * @param ListResponseRuleFieldsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListResponseRuleFieldsResponse
     */
    public function listResponseRuleFieldsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseTriggerType) {
            @$body['ResponseTriggerType'] = $request->responseTriggerType;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListResponseRuleFields',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListResponseRuleFieldsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of fields for automated response rules.
     *
     * @remarks
     * Notifications are subject to frequency and time limits.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - ListResponseRuleFieldsRequest
     *
     * @returns ListResponseRuleFieldsResponse
     *
     * @param ListResponseRuleFieldsRequest $request
     *
     * @return ListResponseRuleFieldsResponse
     */
    public function listResponseRuleFields($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listResponseRuleFieldsWithOptions($request, $runtime);
    }

    /**
     * Queries automatic response rules by page.
     *
     * @remarks
     * Notification sending is limited by frequency and time. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - ListResponseRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResponseRulesResponse
     *
     * @param ListResponseRulesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListResponseRulesResponse
     */
    public function listResponseRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->readOnly) {
            @$body['ReadOnly'] = $request->readOnly;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseActionType) {
            @$body['ResponseActionType'] = $request->responseActionType;
        }

        if (null !== $request->responseExecutionMode) {
            @$body['ResponseExecutionMode'] = $request->responseExecutionMode;
        }

        if (null !== $request->responseRuleId) {
            @$body['ResponseRuleId'] = $request->responseRuleId;
        }

        if (null !== $request->responseRuleName) {
            @$body['ResponseRuleName'] = $request->responseRuleName;
        }

        if (null !== $request->responseRuleStatus) {
            @$body['ResponseRuleStatus'] = $request->responseRuleStatus;
        }

        if (null !== $request->responseRuleType) {
            @$body['ResponseRuleType'] = $request->responseRuleType;
        }

        if (null !== $request->responseTriggerType) {
            @$body['ResponseTriggerType'] = $request->responseTriggerType;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListResponseRules',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListResponseRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries automatic response rules by page.
     *
     * @remarks
     * Notification sending is limited by frequency and time. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - ListResponseRulesRequest
     *
     * @returns ListResponseRulesResponse
     *
     * @param ListResponseRulesRequest $request
     *
     * @return ListResponseRulesResponse
     */
    public function listResponseRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listResponseRulesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of tags.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON Configurations string. We provide a utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagsResponse
     *
     * @param ListTagsRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return ListTagsResponse
     */
    public function listTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->targetRelation) {
            @$body['TargetRelation'] = $request->targetRelation;
        }

        if (null !== $request->targetType) {
            @$body['TargetType'] = $request->targetType;
        }

        if (null !== $request->targetUuid) {
            @$body['TargetUuid'] = $request->targetUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListTags',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of tags.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON Configurations string. We provide a utility class with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListTagsRequest
     *
     * @returns ListTagsResponse
     *
     * @param ListTagsRequest $request
     *
     * @return ListTagsResponse
     */
    public function listTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of traffic statistics.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - ListTrafficStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTrafficStatisticsResponse
     *
     * @param ListTrafficStatisticsRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ListTrafficStatisticsResponse
     */
    public function listTrafficStatisticsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTrafficStatisticsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->logUserIds) {
            $request->logUserIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->logUserIds, 'LogUserIds', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logUserIdsShrink) {
            @$body['LogUserIds'] = $request->logUserIdsShrink;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionTag) {
            @$body['RegionTag'] = $request->regionTag;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->trafficStatisticPeriod) {
            @$body['TrafficStatisticPeriod'] = $request->trafficStatisticPeriod;
        }

        if (null !== $request->trafficStatisticPeriodType) {
            @$body['TrafficStatisticPeriodType'] = $request->trafficStatisticPeriodType;
        }

        if (null !== $request->trafficStatisticType) {
            @$body['TrafficStatisticType'] = $request->trafficStatisticType;
        }

        if (null !== $request->trafficType) {
            @$body['TrafficType'] = $request->trafficType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListTrafficStatistics',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTrafficStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of traffic statistics.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListTrafficStatisticsRequest
     *
     * @returns ListTrafficStatisticsResponse
     *
     * @param ListTrafficStatisticsRequest $request
     *
     * @return ListTrafficStatisticsResponse
     */
    public function listTrafficStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTrafficStatisticsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of upgrade items.
     *
     * @remarks
     * The JsonConfig input parameter is a complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. Refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListUpgradeItemsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUpgradeItemsResponse
     *
     * @param ListUpgradeItemsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListUpgradeItemsResponse
     */
    public function listUpgradeItemsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListUpgradeItems',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUpgradeItemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of upgrade items.
     *
     * @remarks
     * The JsonConfig input parameter is a complex JSON configuration. To help you configure it, we provide a utility class with specific configuration examples. Refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ListUpgradeItemsRequest
     *
     * @returns ListUpgradeItemsResponse
     *
     * @param ListUpgradeItemsRequest $request
     *
     * @return ListUpgradeItemsResponse
     */
    public function listUpgradeItems($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUpgradeItemsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of vendors.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param tmpReq - ListVendorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVendorsResponse
     *
     * @param ListVendorsRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return ListVendorsResponse
     */
    public function listVendorsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListVendorsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->vendorIds) {
            $request->vendorIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vendorIds, 'VendorIds', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorIdsShrink) {
            @$body['VendorIds'] = $request->vendorIdsShrink;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        if (null !== $request->vendorType) {
            @$body['VendorType'] = $request->vendorType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListVendors',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVendorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of vendors.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - ListVendorsRequest
     *
     * @returns ListVendorsResponse
     *
     * @param ListVendorsRequest $request
     *
     * @return ListVendorsResponse
     */
    public function listVendors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVendorsWithOptions($request, $runtime);
    }

    /**
     * Refreshes a data source.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param request - RefreshDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshDataSourceResponse
     *
     * @param RefreshDataSourceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RefreshDataSourceResponse
     */
    public function refreshDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RefreshDataSource',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefreshDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refreshes a data source.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent outside this time window.
     *
     * @param request - RefreshDataSourceRequest
     *
     * @returns RefreshDataSourceResponse
     *
     * @param RefreshDataSourceRequest $request
     *
     * @return RefreshDataSourceResponse
     */
    public function refreshDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refreshDataSourceWithOptions($request, $runtime);
    }

    /**
     * Resets the log storage for a user.
     *
     * @param request - ResetDataStorageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetDataStorageResponse
     *
     * @param ResetDataStorageRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ResetDataStorageResponse
     */
    public function resetDataStorageWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResetDataStorage',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetDataStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the log storage for a user.
     *
     * @param request - ResetDataStorageRequest
     *
     * @returns ResetDataStorageResponse
     *
     * @param ResetDataStorageRequest $request
     *
     * @return ResetDataStorageResponse
     */
    public function resetDataStorage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetDataStorageWithOptions($request, $runtime);
    }

    /**
     * Resumes the Server-Sent Events (SSE) event stream for a specified security operations agent turn incrementally based on the run cursor.
     *
     * @remarks
     * Resumes the event stream for a security operations agent conversation turn from a specified cursor.
     *
     * @param tmpReq - ResumeCopilotTurnStreamRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResumeCopilotTurnStreamResponse
     *
     * @param ResumeCopilotTurnStreamRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ResumeCopilotTurnStreamResponse
     */
    public function resumeCopilotTurnStreamWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ResumeCopilotTurnStreamShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->cursorByRun) {
            $request->cursorByRunShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->cursorByRun, 'CursorByRun', 'json');
        }

        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->cursorByRunShrink) {
            @$body['CursorByRun'] = $request->cursorByRunShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        if (null !== $request->turnId) {
            @$body['TurnId'] = $request->turnId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResumeCopilotTurnStream',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield ResumeCopilotTurnStreamResponse::fromMap([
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
     * Resumes the Server-Sent Events (SSE) event stream for a specified security operations agent turn incrementally based on the run cursor.
     *
     * @remarks
     * Resumes the event stream for a security operations agent conversation turn from a specified cursor.
     *
     * @param tmpReq - ResumeCopilotTurnStreamRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResumeCopilotTurnStreamResponse
     *
     * @param ResumeCopilotTurnStreamRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ResumeCopilotTurnStreamResponse
     */
    public function resumeCopilotTurnStreamWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ResumeCopilotTurnStreamShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->cursorByRun) {
            $request->cursorByRunShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->cursorByRun, 'CursorByRun', 'json');
        }

        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->cursorByRunShrink) {
            @$body['CursorByRun'] = $request->cursorByRunShrink;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->traceId) {
            @$body['TraceId'] = $request->traceId;
        }

        if (null !== $request->turnId) {
            @$body['TurnId'] = $request->turnId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResumeCopilotTurnStream',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);

        return ResumeCopilotTurnStreamResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resumes the Server-Sent Events (SSE) event stream for a specified security operations agent turn incrementally based on the run cursor.
     *
     * @remarks
     * Resumes the event stream for a security operations agent conversation turn from a specified cursor.
     *
     * @param request - ResumeCopilotTurnStreamRequest
     *
     * @returns ResumeCopilotTurnStreamResponse
     *
     * @param ResumeCopilotTurnStreamRequest $request
     *
     * @return ResumeCopilotTurnStreamResponse
     */
    public function resumeCopilotTurnStream($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resumeCopilotTurnStreamWithOptions($request, $runtime);
    }

    /**
     * Sets the default version of a normalization rule.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - SetDefaultNormalizationRuleVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDefaultNormalizationRuleVersionResponse
     *
     * @param SetDefaultNormalizationRuleVersionRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return SetDefaultNormalizationRuleVersionResponse
     */
    public function setDefaultNormalizationRuleVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationRuleVersion) {
            @$body['NormalizationRuleVersion'] = $request->normalizationRuleVersion;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetDefaultNormalizationRuleVersion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDefaultNormalizationRuleVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the default version of a normalization rule.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - SetDefaultNormalizationRuleVersionRequest
     *
     * @returns SetDefaultNormalizationRuleVersionResponse
     *
     * @param SetDefaultNormalizationRuleVersionRequest $request
     *
     * @return SetDefaultNormalizationRuleVersionResponse
     */
    public function setDefaultNormalizationRuleVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDefaultNormalizationRuleVersionWithOptions($request, $runtime);
    }

    /**
     * Updates an alert.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00, and no notifications are sent outside this time frame.
     *
     * @param request - UpdateAlertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertResponse
     *
     * @param UpdateAlertRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateAlertResponse
     */
    public function updateAlertWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertStatus) {
            @$body['AlertStatus'] = $request->alertStatus;
        }

        if (null !== $request->alertUuid) {
            @$body['AlertUuid'] = $request->alertUuid;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlert',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAlertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an alert.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00, and no notifications are sent outside this time frame.
     *
     * @param request - UpdateAlertRequest
     *
     * @returns UpdateAlertResponse
     *
     * @param UpdateAlertRequest $request
     *
     * @return UpdateAlertResponse
     */
    public function updateAlert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAlertWithOptions($request, $runtime);
    }

    /**
     * Updates the auto-dispose configuration.
     *
     * @remarks
     * The `JsonConfig` parameter is a complex JSON configuration. See the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java) for helper utility classes and configuration examples.
     *
     * @param request - UpdateAutoDisposeConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAutoDisposeConfigResponse
     *
     * @param UpdateAutoDisposeConfigRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAutoDisposeConfigResponse
     */
    public function updateAutoDisposeConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoDecisionStatus) {
            @$body['AutoDecisionStatus'] = $request->autoDecisionStatus;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productCode) {
            @$body['ProductCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAutoDisposeConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAutoDisposeConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the auto-dispose configuration.
     *
     * @remarks
     * The `JsonConfig` parameter is a complex JSON configuration. See the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java) for helper utility classes and configuration examples.
     *
     * @param request - UpdateAutoDisposeConfigRequest
     *
     * @returns UpdateAutoDisposeConfigResponse
     *
     * @param UpdateAutoDisposeConfigRequest $request
     *
     * @return UpdateAutoDisposeConfigResponse
     */
    public function updateAutoDisposeConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAutoDisposeConfigWithOptions($request, $runtime);
    }

    /**
     * Updates an automatic alert analysis record.
     *
     * @remarks
     * The AutoDecisionEntityList parameter is a JSON-formatted string. A helper class is available to simplify its creation. For an example, see the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateAutoDisposeRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAutoDisposeRecordResponse
     *
     * @param UpdateAutoDisposeRecordRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAutoDisposeRecordResponse
     */
    public function updateAutoDisposeRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoDecisionConclusion) {
            @$body['AutoDecisionConclusion'] = $request->autoDecisionConclusion;
        }

        if (null !== $request->autoDecisionEntityList) {
            @$body['AutoDecisionEntityList'] = $request->autoDecisionEntityList;
        }

        if (null !== $request->autoDecisionResult) {
            @$body['AutoDecisionResult'] = $request->autoDecisionResult;
        }

        if (null !== $request->autoDisposeRecordId) {
            @$body['AutoDisposeRecordId'] = $request->autoDisposeRecordId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAutoDisposeRecord',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAutoDisposeRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an automatic alert analysis record.
     *
     * @remarks
     * The AutoDecisionEntityList parameter is a JSON-formatted string. A helper class is available to simplify its creation. For an example, see the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateAutoDisposeRecordRequest
     *
     * @returns UpdateAutoDisposeRecordResponse
     *
     * @param UpdateAutoDisposeRecordRequest $request
     *
     * @return UpdateAutoDisposeRecordResponse
     */
    public function updateAutoDisposeRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAutoDisposeRecordWithOptions($request, $runtime);
    }

    /**
     * Updates a batch data ingestion task.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting tool class that contains configuration examples is provided to help you. For more information, see the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - UpdateDataBatchIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataBatchIngestionResponse
     *
     * @param UpdateDataBatchIngestionRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateDataBatchIngestionResponse
     */
    public function updateDataBatchIngestionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateDataBatchIngestionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataIngestionIds) {
            $request->dataIngestionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataIngestionIds, 'DataIngestionIds', 'simple');
        }

        if (null !== $tmpReq->logUserIds) {
            $request->logUserIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->logUserIds, 'LogUserIds', 'simple');
        }

        $body = [];
        if (null !== $request->autoScanNew) {
            @$body['AutoScanNew'] = $request->autoScanNew;
        }

        if (null !== $request->dataBatchIngestionMode) {
            @$body['DataBatchIngestionMode'] = $request->dataBatchIngestionMode;
        }

        if (null !== $request->dataIngestionIdsShrink) {
            @$body['DataIngestionIds'] = $request->dataIngestionIdsShrink;
        }

        if (null !== $request->dataSourceRecognizeEnabled) {
            @$body['DataSourceRecognizeEnabled'] = $request->dataSourceRecognizeEnabled;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logUserIdsShrink) {
            @$body['LogUserIds'] = $request->logUserIdsShrink;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataBatchIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataBatchIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a batch data ingestion task.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting tool class that contains configuration examples is provided to help you. For more information, see the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDataBatchIngestionRequest
     *
     * @returns UpdateDataBatchIngestionResponse
     *
     * @param UpdateDataBatchIngestionRequest $request
     *
     * @return UpdateDataBatchIngestionResponse
     */
    public function updateDataBatchIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataBatchIngestionWithOptions($request, $runtime);
    }

    /**
     * Updates a collector.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00 (UTC+8). No notifications are sent outside this time range.
     *
     * @param request - UpdateDataConnectorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataConnectorResponse
     *
     * @param UpdateDataConnectorRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDataConnectorResponse
     */
    public function updateDataConnectorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->authConfigId) {
            @$body['AuthConfigId'] = $request->authConfigId;
        }

        if (null !== $request->authConfigProduct) {
            @$body['AuthConfigProduct'] = $request->authConfigProduct;
        }

        if (null !== $request->authConfigVendor) {
            @$body['AuthConfigVendor'] = $request->authConfigVendor;
        }

        if (null !== $request->dataConnectorConfig) {
            @$body['DataConnectorConfig'] = $request->dataConnectorConfig;
        }

        if (null !== $request->dataConnectorId) {
            @$body['DataConnectorId'] = $request->dataConnectorId;
        }

        if (null !== $request->dataConnectorStatus) {
            @$body['DataConnectorStatus'] = $request->dataConnectorStatus;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataConnector',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a collector.
     *
     * @remarks
     * Notifications are subject to frequency and time restrictions.
     * Each user can receive a maximum of two notifications per day between 08:00 and 20:00 (UTC+8). No notifications are sent outside this time range.
     *
     * @param request - UpdateDataConnectorRequest
     *
     * @returns UpdateDataConnectorResponse
     *
     * @param UpdateDataConnectorRequest $request
     *
     * @return UpdateDataConnectorResponse
     */
    public function updateDataConnector($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataConnectorWithOptions($request, $runtime);
    }

    /**
     * Updates the ingestion policy.
     *
     * @remarks
     * Notification sending is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - UpdateDataIngestionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataIngestionResponse
     *
     * @param UpdateDataIngestionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDataIngestionResponse
     */
    public function updateDataIngestionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionId) {
            @$body['DataIngestionId'] = $request->dataIngestionId;
        }

        if (null !== $request->dataIngestionMode) {
            @$body['DataIngestionMode'] = $request->dataIngestionMode;
        }

        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataIngestion',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataIngestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the ingestion policy.
     *
     * @remarks
     * Notification sending is subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00, and no notifications are sent at other times.
     *
     * @param request - UpdateDataIngestionRequest
     *
     * @returns UpdateDataIngestionResponse
     *
     * @param UpdateDataIngestionRequest $request
     *
     * @return UpdateDataIngestionResponse
     */
    public function updateDataIngestion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataIngestionWithOptions($request, $runtime);
    }

    /**
     * Updates the data ingestion template.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - UpdateDataIngestionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataIngestionTemplateResponse
     *
     * @param UpdateDataIngestionTemplateRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateDataIngestionTemplateResponse
     */
    public function updateDataIngestionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataIngestionStatus) {
            @$body['DataIngestionStatus'] = $request->dataIngestionStatus;
        }

        if (null !== $request->dataIngestionTemplateId) {
            @$body['DataIngestionTemplateId'] = $request->dataIngestionTemplateId;
        }

        if (null !== $request->dataIngestionTemplateName) {
            @$body['DataIngestionTemplateName'] = $request->dataIngestionTemplateName;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataIngestionTemplate',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataIngestionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the data ingestion template.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive a maximum of two notifications per day between 08:00 and 20:00. No notifications are sent at other times.
     *
     * @param request - UpdateDataIngestionTemplateRequest
     *
     * @returns UpdateDataIngestionTemplateResponse
     *
     * @param UpdateDataIngestionTemplateRequest $request
     *
     * @return UpdateDataIngestionTemplateResponse
     */
    public function updateDataIngestionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataIngestionTemplateWithOptions($request, $runtime);
    }

    /**
     * Updates a dataset.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - UpdateDataSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataSetResponse
     *
     * @param UpdateDataSetRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateDataSetResponse
     */
    public function updateDataSetWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetDescription) {
            @$body['DataSetDescription'] = $request->dataSetDescription;
        }

        if (null !== $request->dataSetFileName) {
            @$body['DataSetFileName'] = $request->dataSetFileName;
        }

        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetName) {
            @$body['DataSetName'] = $request->dataSetName;
        }

        if (null !== $request->dataSetStatus) {
            @$body['DataSetStatus'] = $request->dataSetStatus;
        }

        $bodyFlat = [];
        if (null !== $request->ipWhitelistRecognizers) {
            @$bodyFlat['IpWhitelistRecognizers'] = $request->ipWhitelistRecognizers;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataSet',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a dataset.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - UpdateDataSetRequest
     *
     * @returns UpdateDataSetResponse
     *
     * @param UpdateDataSetRequest $request
     *
     * @return UpdateDataSetResponse
     */
    public function updateDataSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataSetWithOptions($request, $runtime);
    }

    /**
     * Updates dataset records.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00, and no notifications are sent outside this period.
     *
     * @param request - UpdateDataSetRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataSetRecordResponse
     *
     * @param UpdateDataSetRecordRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDataSetRecordResponse
     */
    public function updateDataSetRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSetFileName) {
            @$body['DataSetFileName'] = $request->dataSetFileName;
        }

        if (null !== $request->dataSetId) {
            @$body['DataSetId'] = $request->dataSetId;
        }

        if (null !== $request->dataSetRecords) {
            @$body['DataSetRecords'] = $request->dataSetRecords;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataSetRecord',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataSetRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates dataset records.
     *
     * @remarks
     * Notifications are subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00, and no notifications are sent outside this period.
     *
     * @param request - UpdateDataSetRecordRequest
     *
     * @returns UpdateDataSetRecordResponse
     *
     * @param UpdateDataSetRecordRequest $request
     *
     * @return UpdateDataSetRecordResponse
     */
    public function updateDataSetRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataSetRecordWithOptions($request, $runtime);
    }

    /**
     * Updates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. A supporting utility class is provided to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataSourceResponse
     *
     * @param UpdateDataSourceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateDataSourceResponse
     */
    public function updateDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSourceFrom) {
            @$body['DataSourceFrom'] = $request->dataSourceFrom;
        }

        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->dataSourceName) {
            @$body['DataSourceName'] = $request->dataSourceName;
        }

        if (null !== $request->dataSourceRecognizeEnabled) {
            @$body['DataSourceRecognizeEnabled'] = $request->dataSourceRecognizeEnabled;
        }

        $bodyFlat = [];
        if (null !== $request->dataSourceStores) {
            @$bodyFlat['DataSourceStores'] = $request->dataSourceStores;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataSource',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a data source.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. A supporting utility class is provided to assist with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDataSourceRequest
     *
     * @returns UpdateDataSourceResponse
     *
     * @param UpdateDataSourceRequest $request
     *
     * @return UpdateDataSourceResponse
     */
    public function updateDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataSourceWithOptions($request, $runtime);
    }

    /**
     * Modifies a data source template.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON configurations. To simplify this, we provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - UpdateDataSourceTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataSourceTemplateResponse
     *
     * @param UpdateDataSourceTemplateRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateDataSourceTemplateResponse
     */
    public function updateDataSourceTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateDataSourceTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->logUserIds) {
            $request->logUserIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->logUserIds, 'LogUserIds', 'simple');
        }

        $query = [];
        if (null !== $request->dataSourceRecognizeEnabled) {
            @$query['DataSourceRecognizeEnabled'] = $request->dataSourceRecognizeEnabled;
        }

        $body = [];
        if (null !== $request->autoScanNew) {
            @$body['AutoScanNew'] = $request->autoScanNew;
        }

        if (null !== $request->dataSourceTemplateId) {
            @$body['DataSourceTemplateId'] = $request->dataSourceTemplateId;
        }

        if (null !== $request->dataSourceTemplateName) {
            @$body['DataSourceTemplateName'] = $request->dataSourceTemplateName;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectPattern) {
            @$body['LogProjectPattern'] = $request->logProjectPattern;
        }

        if (null !== $request->logRegionIds) {
            @$body['LogRegionIds'] = $request->logRegionIds;
        }

        if (null !== $request->logStorePattern) {
            @$body['LogStorePattern'] = $request->logStorePattern;
        }

        if (null !== $request->logUserIdsShrink) {
            @$body['LogUserIds'] = $request->logUserIdsShrink;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataSourceTemplate',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataSourceTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a data source template.
     *
     * @remarks
     * The JsonConfig request parameter involves highly complex JSON configurations. To simplify this, we provide a supporting utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDataSourceTemplateRequest
     *
     * @returns UpdateDataSourceTemplateResponse
     *
     * @param UpdateDataSourceTemplateRequest $request
     *
     * @return UpdateDataSourceTemplateResponse
     */
    public function updateDataSourceTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataSourceTemplateWithOptions($request, $runtime);
    }

    /**
     * Updates the log storage region in log management.
     *
     * @remarks
     * Updates the log storage region or the global switch for multi-account centralized delivery. Submit these two operations separately. Before modifying the global switch, call GetDataStorage and use the returned ConfigurationVersion and TargetProject values. Do not copy the fixed version and account from the examples. The current V2 version does not support the legacy DeliveryStatus global switch. After the update, call GetDataStorage again to obtain the latest configuration.
     *
     * @param request - UpdateDataStorageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataStorageResponse
     *
     * @param UpdateDataStorageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateDataStorageResponse
     */
    public function updateDataStorageWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->configurationVersion) {
            @$body['ConfigurationVersion'] = $request->configurationVersion;
        }

        if (null !== $request->dataStorageRegionId) {
            @$body['DataStorageRegionId'] = $request->dataStorageRegionId;
        }

        if (null !== $request->deliveryStatus) {
            @$body['DeliveryStatus'] = $request->deliveryStatus;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->multiAccountDeliveryEnabled) {
            @$body['MultiAccountDeliveryEnabled'] = $request->multiAccountDeliveryEnabled;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->targetProject) {
            @$body['TargetProject'] = $request->targetProject;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataStorage',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the log storage region in log management.
     *
     * @remarks
     * Updates the log storage region or the global switch for multi-account centralized delivery. Submit these two operations separately. Before modifying the global switch, call GetDataStorage and use the returned ConfigurationVersion and TargetProject values. Do not copy the fixed version and account from the examples. The current V2 version does not support the legacy DeliveryStatus global switch. After the update, call GetDataStorage again to obtain the latest configuration.
     *
     * @param request - UpdateDataStorageRequest
     *
     * @returns UpdateDataStorageResponse
     *
     * @param UpdateDataStorageRequest $request
     *
     * @return UpdateDataStorageResponse
     */
    public function updateDataStorage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataStorageWithOptions($request, $runtime);
    }

    /**
     * Modifies the log delivery status.
     *
     * @remarks
     * Before you call this operation, make sure that the Cloud Security Center (Cloud SIEM) data storage service is activated for your account and the data storage order has not expired. You can call the GetDataStorage operation to check the status of the data storage order.
     *
     * @param tmpReq - UpdateDataStorageDeliveryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataStorageDeliveryResponse
     *
     * @param UpdateDataStorageDeliveryRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateDataStorageDeliveryResponse
     */
    public function updateDataStorageDeliveryWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateDataStorageDeliveryShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->selectedAccountIds) {
            $request->selectedAccountIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->selectedAccountIds, 'SelectedAccountIds', 'simple');
        }

        $body = [];
        if (null !== $request->autoIncludeNewAccounts) {
            @$body['AutoIncludeNewAccounts'] = $request->autoIncludeNewAccounts;
        }

        if (null !== $request->configurationVersion) {
            @$body['ConfigurationVersion'] = $request->configurationVersion;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logCode) {
            @$body['LogCode'] = $request->logCode;
        }

        if (null !== $request->logDeliveryStatus) {
            @$body['LogDeliveryStatus'] = $request->logDeliveryStatus;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->selectedAccountIdsShrink) {
            @$body['SelectedAccountIds'] = $request->selectedAccountIdsShrink;
        }

        if (null !== $request->subUserId) {
            @$body['SubUserId'] = $request->subUserId;
        }

        if (null !== $request->targetProject) {
            @$body['TargetProject'] = $request->targetProject;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataStorageDelivery',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataStorageDeliveryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the log delivery status.
     *
     * @remarks
     * Before you call this operation, make sure that the Cloud Security Center (Cloud SIEM) data storage service is activated for your account and the data storage order has not expired. You can call the GetDataStorage operation to check the status of the data storage order.
     *
     * @param request - UpdateDataStorageDeliveryRequest
     *
     * @returns UpdateDataStorageDeliveryResponse
     *
     * @param UpdateDataStorageDeliveryRequest $request
     *
     * @return UpdateDataStorageDeliveryResponse
     */
    public function updateDataStorageDelivery($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataStorageDeliveryWithOptions($request, $runtime);
    }

    /**
     * Modifies the storage duration of logs.
     *
     * @param request - UpdateDataStorageTtlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataStorageTtlResponse
     *
     * @param UpdateDataStorageTtlRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateDataStorageTtlResponse
     */
    public function updateDataStorageTtlWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logStoreColdTtl) {
            @$body['LogStoreColdTtl'] = $request->logStoreColdTtl;
        }

        if (null !== $request->logStoreHotTtl) {
            @$body['LogStoreHotTtl'] = $request->logStoreHotTtl;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logStoreTtl) {
            @$body['LogStoreTtl'] = $request->logStoreTtl;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataStorageTtl',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataStorageTtlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the storage duration of logs.
     *
     * @param request - UpdateDataStorageTtlRequest
     *
     * @returns UpdateDataStorageTtlResponse
     *
     * @param UpdateDataStorageTtlRequest $request
     *
     * @return UpdateDataStorageTtlResponse
     */
    public function updateDataStorageTtl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataStorageTtlWithOptions($request, $runtime);
    }

    /**
     * Updates a detection rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDetectionRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDetectionRuleResponse
     *
     * @param UpdateDetectionRuleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDetectionRuleResponse
     */
    public function updateDetectionRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertAttCk) {
            @$body['AlertAttCk'] = $request->alertAttCk;
        }

        if (null !== $request->alertAttCkMapping) {
            @$body['AlertAttCkMapping'] = $request->alertAttCkMapping;
        }

        if (null !== $request->alertDescription) {
            @$body['AlertDescription'] = $request->alertDescription;
        }

        if (null !== $request->alertLevel) {
            @$body['AlertLevel'] = $request->alertLevel;
        }

        if (null !== $request->alertLevelMapping) {
            @$body['AlertLevelMapping'] = $request->alertLevelMapping;
        }

        if (null !== $request->alertName) {
            @$body['AlertName'] = $request->alertName;
        }

        if (null !== $request->alertSchemaId) {
            @$body['AlertSchemaId'] = $request->alertSchemaId;
        }

        if (null !== $request->alertTacticId) {
            @$body['AlertTacticId'] = $request->alertTacticId;
        }

        if (null !== $request->alertThresholdCount) {
            @$body['AlertThresholdCount'] = $request->alertThresholdCount;
        }

        if (null !== $request->alertThresholdGroup) {
            @$body['AlertThresholdGroup'] = $request->alertThresholdGroup;
        }

        if (null !== $request->alertThresholdPeriod) {
            @$body['AlertThresholdPeriod'] = $request->alertThresholdPeriod;
        }

        if (null !== $request->alertType) {
            @$body['AlertType'] = $request->alertType;
        }

        if (null !== $request->alertTypeMapping) {
            @$body['AlertTypeMapping'] = $request->alertTypeMapping;
        }

        if (null !== $request->detectionExpressionContent) {
            @$body['DetectionExpressionContent'] = $request->detectionExpressionContent;
        }

        if (null !== $request->detectionExpressionType) {
            @$body['DetectionExpressionType'] = $request->detectionExpressionType;
        }

        if (null !== $request->detectionRuleDescription) {
            @$body['DetectionRuleDescription'] = $request->detectionRuleDescription;
        }

        if (null !== $request->detectionRuleId) {
            @$body['DetectionRuleId'] = $request->detectionRuleId;
        }

        if (null !== $request->detectionRuleName) {
            @$body['DetectionRuleName'] = $request->detectionRuleName;
        }

        if (null !== $request->detectionRuleStatus) {
            @$body['DetectionRuleStatus'] = $request->detectionRuleStatus;
        }

        if (null !== $request->detectionRuleTemplateId) {
            @$body['DetectionRuleTemplateId'] = $request->detectionRuleTemplateId;
        }

        if (null !== $request->detectionRuleTemplateVersion) {
            @$body['DetectionRuleTemplateVersion'] = $request->detectionRuleTemplateVersion;
        }

        if (null !== $request->detectionRuleType) {
            @$body['DetectionRuleType'] = $request->detectionRuleType;
        }

        if (null !== $request->entityMappings) {
            @$body['EntityMappings'] = $request->entityMappings;
        }

        if (null !== $request->incidentAggregationExpression) {
            @$body['IncidentAggregationExpression'] = $request->incidentAggregationExpression;
        }

        if (null !== $request->incidentAggregationType) {
            @$body['IncidentAggregationType'] = $request->incidentAggregationType;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logCategoryId) {
            @$body['LogCategoryId'] = $request->logCategoryId;
        }

        if (null !== $request->logSchemaId) {
            @$body['LogSchemaId'] = $request->logSchemaId;
        }

        if (null !== $request->playbookParameters) {
            @$body['PlaybookParameters'] = $request->playbookParameters;
        }

        if (null !== $request->playbookUuid) {
            @$body['PlaybookUuid'] = $request->playbookUuid;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->scheduleBeginTime) {
            @$body['ScheduleBeginTime'] = $request->scheduleBeginTime;
        }

        if (null !== $request->scheduleExpression) {
            @$body['ScheduleExpression'] = $request->scheduleExpression;
        }

        if (null !== $request->scheduleMaxRetries) {
            @$body['ScheduleMaxRetries'] = $request->scheduleMaxRetries;
        }

        if (null !== $request->scheduleMaxTimeout) {
            @$body['ScheduleMaxTimeout'] = $request->scheduleMaxTimeout;
        }

        if (null !== $request->scheduleType) {
            @$body['ScheduleType'] = $request->scheduleType;
        }

        if (null !== $request->scheduleWindow) {
            @$body['ScheduleWindow'] = $request->scheduleWindow;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDetectionRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDetectionRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a detection rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. We provide a utility class to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateDetectionRuleRequest
     *
     * @returns UpdateDetectionRuleResponse
     *
     * @param UpdateDetectionRuleRequest $request
     *
     * @return UpdateDetectionRuleResponse
     */
    public function updateDetectionRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDetectionRuleWithOptions($request, $runtime);
    }

    /**
     * Updates the global configuration of the current account by configuration item name.
     *
     * @remarks
     * When updating the observability configuration, first call GetGlobalConfig to retrieve the original values and retain the fields that do not require modification. You cannot change a configured storage region by using this operation. After the update, query the configuration again to verify the changes.
     *
     * @param request - UpdateGlobalConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGlobalConfigResponse
     *
     * @param UpdateGlobalConfigRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateGlobalConfigResponse
     */
    public function updateGlobalConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->globalConfigName) {
            @$body['GlobalConfigName'] = $request->globalConfigName;
        }

        if (null !== $request->globalConfigValue) {
            @$body['GlobalConfigValue'] = $request->globalConfigValue;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGlobalConfig',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGlobalConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the global configuration of the current account by configuration item name.
     *
     * @remarks
     * When updating the observability configuration, first call GetGlobalConfig to retrieve the original values and retain the fields that do not require modification. You cannot change a configured storage region by using this operation. After the update, query the configuration again to verify the changes.
     *
     * @param request - UpdateGlobalConfigRequest
     *
     * @returns UpdateGlobalConfigResponse
     *
     * @param UpdateGlobalConfigRequest $request
     *
     * @return UpdateGlobalConfigResponse
     */
    public function updateGlobalConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGlobalConfigWithOptions($request, $runtime);
    }

    /**
     * Updates a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter contains complex JSON configurations. We provide a utility class to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param tmpReq - UpdateNormalizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNormalizationRuleResponse
     *
     * @param UpdateNormalizationRuleRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateNormalizationRuleResponse
     */
    public function updateNormalizationRuleWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateNormalizationRuleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->normalizationRuleIds) {
            $request->normalizationRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->normalizationRuleIds, 'NormalizationRuleIds', 'json');
        }

        $body = [];
        if (null !== $request->extendContentPacked) {
            @$body['ExtendContentPacked'] = $request->extendContentPacked;
        }

        if (null !== $request->extendFieldStoreMode) {
            @$body['ExtendFieldStoreMode'] = $request->extendFieldStoreMode;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationRuleDescription) {
            @$body['NormalizationRuleDescription'] = $request->normalizationRuleDescription;
        }

        if (null !== $request->normalizationRuleExpression) {
            @$body['NormalizationRuleExpression'] = $request->normalizationRuleExpression;
        }

        if (null !== $request->normalizationRuleFormat) {
            @$body['NormalizationRuleFormat'] = $request->normalizationRuleFormat;
        }

        if (null !== $request->normalizationRuleId) {
            @$body['NormalizationRuleId'] = $request->normalizationRuleId;
        }

        if (null !== $request->normalizationRuleIdsShrink) {
            @$body['NormalizationRuleIds'] = $request->normalizationRuleIdsShrink;
        }

        if (null !== $request->normalizationRuleMode) {
            @$body['NormalizationRuleMode'] = $request->normalizationRuleMode;
        }

        if (null !== $request->normalizationRuleName) {
            @$body['NormalizationRuleName'] = $request->normalizationRuleName;
        }

        if (null !== $request->normalizationRuleType) {
            @$body['NormalizationRuleType'] = $request->normalizationRuleType;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSecurityDomainId) {
            @$body['NormalizationSecurityDomainId'] = $request->normalizationSecurityDomainId;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateNormalizationRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNormalizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a normalization rule.
     *
     * @remarks
     * The JsonConfig request parameter contains complex JSON configurations. We provide a utility class to help with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateNormalizationRuleRequest
     *
     * @returns UpdateNormalizationRuleResponse
     *
     * @param UpdateNormalizationRuleRequest $request
     *
     * @return UpdateNormalizationRuleResponse
     */
    public function updateNormalizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNormalizationRuleWithOptions($request, $runtime);
    }

    /**
     * Updates a normalization schema.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateNormalizationSchemaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNormalizationSchemaResponse
     *
     * @param UpdateNormalizationSchemaRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateNormalizationSchemaResponse
     */
    public function updateNormalizationSchemaWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->normalizationFields) {
            @$body['NormalizationFields'] = $request->normalizationFields;
        }

        if (null !== $request->normalizationSchemaDescription) {
            @$body['NormalizationSchemaDescription'] = $request->normalizationSchemaDescription;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->normalizationSchemaName) {
            @$body['NormalizationSchemaName'] = $request->normalizationSchemaName;
        }

        if (null !== $request->normalizationSchemaType) {
            @$body['NormalizationSchemaType'] = $request->normalizationSchemaType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateNormalizationSchema',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNormalizationSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a normalization schema.
     *
     * @remarks
     * The input parameter JsonConfig is a complex JSON configuration. A utility class is provided to help with specific configuration examples. For more information, refer to [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateNormalizationSchemaRequest
     *
     * @returns UpdateNormalizationSchemaResponse
     *
     * @param UpdateNormalizationSchemaRequest $request
     *
     * @return UpdateNormalizationSchemaResponse
     */
    public function updateNormalizationSchema($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNormalizationSchemaWithOptions($request, $runtime);
    }

    /**
     * Updates a product.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. To help with specific configuration examples, we provide a utility class. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateProductRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProductResponse
     *
     * @param UpdateProductRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateProductResponse
     */
    public function updateProductWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->productName) {
            @$body['ProductName'] = $request->productName;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProduct',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a product.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. To help with specific configuration examples, we provide a utility class. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateProductRequest
     *
     * @returns UpdateProductResponse
     *
     * @param UpdateProductRequest $request
     *
     * @return UpdateProductResponse
     */
    public function updateProduct($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateProductWithOptions($request, $runtime);
    }

    /**
     * Updates an automated response rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting utility class with specific configuration examples is provided to help you configure it. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateResponseRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResponseRuleResponse
     *
     * @param UpdateResponseRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateResponseRuleResponse
     */
    public function updateResponseRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseActionConfig) {
            @$body['ResponseActionConfig'] = $request->responseActionConfig;
        }

        if (null !== $request->responseActionType) {
            @$body['ResponseActionType'] = $request->responseActionType;
        }

        if (null !== $request->responseExecutionCondition) {
            @$body['ResponseExecutionCondition'] = $request->responseExecutionCondition;
        }

        if (null !== $request->responseExecutionMode) {
            @$body['ResponseExecutionMode'] = $request->responseExecutionMode;
        }

        if (null !== $request->responseRuleId) {
            @$body['ResponseRuleId'] = $request->responseRuleId;
        }

        if (null !== $request->responseRuleName) {
            @$body['ResponseRuleName'] = $request->responseRuleName;
        }

        if (null !== $request->responseRulePriority) {
            @$body['ResponseRulePriority'] = $request->responseRulePriority;
        }

        if (null !== $request->responseRuleRemark) {
            @$body['ResponseRuleRemark'] = $request->responseRuleRemark;
        }

        if (null !== $request->responseRuleStatus) {
            @$body['ResponseRuleStatus'] = $request->responseRuleStatus;
        }

        if (null !== $request->responseTriggerType) {
            @$body['ResponseTriggerType'] = $request->responseTriggerType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateResponseRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateResponseRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an automated response rule.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. A supporting utility class with specific configuration examples is provided to help you configure it. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - UpdateResponseRuleRequest
     *
     * @returns UpdateResponseRuleResponse
     *
     * @param UpdateResponseRuleRequest $request
     *
     * @return UpdateResponseRuleResponse
     */
    public function updateResponseRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateResponseRuleWithOptions($request, $runtime);
    }

    /**
     * Updates the custom tags and remarks for a specified alert, incident, or entity.
     *
     * @remarks
     * Pass the complete list of tags to be retained after the update. Failing to provide tags or passing an empty list may clear existing custom tags. When updating entity tags, you must also specify the associated incident through TargetRelation.
     *
     * @param tmpReq - UpdateTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTagsResponse
     *
     * @param UpdateTagsRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return UpdateTagsResponse
     */
    public function updateTagsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateTagsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'simple');
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->remark) {
            @$body['Remark'] = $request->remark;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->tagsShrink) {
            @$body['Tags'] = $request->tagsShrink;
        }

        if (null !== $request->targetRelation) {
            @$body['TargetRelation'] = $request->targetRelation;
        }

        if (null !== $request->targetType) {
            @$body['TargetType'] = $request->targetType;
        }

        if (null !== $request->targetUuid) {
            @$body['TargetUuid'] = $request->targetUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateTags',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the custom tags and remarks for a specified alert, incident, or entity.
     *
     * @remarks
     * Pass the complete list of tags to be retained after the update. Failing to provide tags or passing an empty list may clear existing custom tags. When updating entity tags, you must also specify the associated incident through TargetRelation.
     *
     * @param request - UpdateTagsRequest
     *
     * @returns UpdateTagsResponse
     *
     * @param UpdateTagsRequest $request
     *
     * @return UpdateTagsResponse
     */
    public function updateTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateTagsWithOptions($request, $runtime);
    }

    /**
     * Updates a vendor.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - UpdateVendorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVendorResponse
     *
     * @param UpdateVendorRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateVendorResponse
     */
    public function updateVendorWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        if (null !== $request->vendorName) {
            @$body['VendorName'] = $request->vendorName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateVendor',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVendorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a vendor.
     *
     * @remarks
     * Notification delivery is subject to frequency and time limits. Each user can receive up to two notifications per day between 08:00 and 20:00. No notifications are sent outside this time frame.
     *
     * @param request - UpdateVendorRequest
     *
     * @returns UpdateVendorResponse
     *
     * @param UpdateVendorRequest $request
     *
     * @return UpdateVendorResponse
     */
    public function updateVendor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVendorWithOptions($request, $runtime);
    }

    /**
     * Validates the log storage.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To simplify this, we provide a utility class to assist with specific configuration examples. For more information, refer to the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ValidateLogStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateLogStoreResponse
     *
     * @param ValidateLogStoreRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ValidateLogStoreResponse
     */
    public function validateLogStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logProjectName) {
            @$body['LogProjectName'] = $request->logProjectName;
        }

        if (null !== $request->logRegionId) {
            @$body['LogRegionId'] = $request->logRegionId;
        }

        if (null !== $request->logStoreName) {
            @$body['LogStoreName'] = $request->logStoreName;
        }

        if (null !== $request->logUserId) {
            @$body['LogUserId'] = $request->logUserId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidateLogStore',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidateLogStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the log storage.
     *
     * @remarks
     * The JsonConfig request parameter is a complex JSON configuration. To simplify this, we provide a utility class to assist with specific configuration examples. For more information, refer to the [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ValidateLogStoreRequest
     *
     * @returns ValidateLogStoreResponse
     *
     * @param ValidateLogStoreRequest $request
     *
     * @return ValidateLogStoreResponse
     */
    public function validateLogStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->validateLogStoreWithOptions($request, $runtime);
    }

    /**
     * Validates normalization rules.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. To simplify the configuration process, a supporting utility class is provided with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ValidateNormalizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateNormalizationRuleResponse
     *
     * @param ValidateNormalizationRuleRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ValidateNormalizationRuleResponse
     */
    public function validateNormalizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->data) {
            @$body['Data'] = $request->data;
        }

        if (null !== $request->extendFieldStoreMode) {
            @$body['ExtendFieldStoreMode'] = $request->extendFieldStoreMode;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->logSample) {
            @$body['LogSample'] = $request->logSample;
        }

        if (null !== $request->normalizationCategoryId) {
            @$body['NormalizationCategoryId'] = $request->normalizationCategoryId;
        }

        if (null !== $request->normalizationRuleExpression) {
            @$body['NormalizationRuleExpression'] = $request->normalizationRuleExpression;
        }

        if (null !== $request->normalizationRuleMode) {
            @$body['NormalizationRuleMode'] = $request->normalizationRuleMode;
        }

        if (null !== $request->normalizationSchemaId) {
            @$body['NormalizationSchemaId'] = $request->normalizationSchemaId;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->vendorId) {
            @$body['VendorId'] = $request->vendorId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidateNormalizationRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidateNormalizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates normalization rules.
     *
     * @remarks
     * The JsonConfig request parameter involves complex JSON configurations. To simplify the configuration process, a supporting utility class is provided with specific configuration examples. For more information, see [Demo](https://github.com/aliyun/cloud-siem-client/blob/master/src/main/java/com/aliyun/security/cloudsiem/client/sample/JobBuilderSample.java).
     *
     * @param request - ValidateNormalizationRuleRequest
     *
     * @returns ValidateNormalizationRuleResponse
     *
     * @param ValidateNormalizationRuleRequest $request
     *
     * @return ValidateNormalizationRuleResponse
     */
    public function validateNormalizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->validateNormalizationRuleWithOptions($request, $runtime);
    }

    /**
     * Simulates an automatic response rule by using samples to check whether each sample matches.
     *
     * @remarks
     * You can simulate a new rule or temporarily adjust a saved rule. Simulation does not save the rule or execute actions.
     * When you simulate by source ID, only the current snapshot is read. Therefore, the result for event update rules is UNKNOWN. To query historical match records, call ListResponseRuleExecutionLogs.
     *
     * @param request - ValidateResponseRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateResponseRuleResponse
     *
     * @param ValidateResponseRuleRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ValidateResponseRuleResponse
     */
    public function validateResponseRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->inputMode) {
            @$body['InputMode'] = $request->inputMode;
        }

        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->responseActionConfig) {
            @$body['ResponseActionConfig'] = $request->responseActionConfig;
        }

        if (null !== $request->responseActionType) {
            @$body['ResponseActionType'] = $request->responseActionType;
        }

        if (null !== $request->responseExecutionCondition) {
            @$body['ResponseExecutionCondition'] = $request->responseExecutionCondition;
        }

        if (null !== $request->responseExecutionMode) {
            @$body['ResponseExecutionMode'] = $request->responseExecutionMode;
        }

        if (null !== $request->responseRuleId) {
            @$body['ResponseRuleId'] = $request->responseRuleId;
        }

        if (null !== $request->responseTriggerType) {
            @$body['ResponseTriggerType'] = $request->responseTriggerType;
        }

        if (null !== $request->returnSamples) {
            @$body['ReturnSamples'] = $request->returnSamples;
        }

        if (null !== $request->roleFor) {
            @$body['RoleFor'] = $request->roleFor;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->samplesJson) {
            @$body['SamplesJson'] = $request->samplesJson;
        }

        if (null !== $request->sourceIdsJson) {
            @$body['SourceIdsJson'] = $request->sourceIdsJson;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidateResponseRule',
            'version' => '2024-12-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidateResponseRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Simulates an automatic response rule by using samples to check whether each sample matches.
     *
     * @remarks
     * You can simulate a new rule or temporarily adjust a saved rule. Simulation does not save the rule or execute actions.
     * When you simulate by source ID, only the current snapshot is read. Therefore, the result for event update rules is UNKNOWN. To query historical match records, call ListResponseRuleExecutionLogs.
     *
     * @param request - ValidateResponseRuleRequest
     *
     * @returns ValidateResponseRuleResponse
     *
     * @param ValidateResponseRuleRequest $request
     *
     * @return ValidateResponseRuleResponse
     */
    public function validateResponseRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->validateResponseRuleWithOptions($request, $runtime);
    }
}
