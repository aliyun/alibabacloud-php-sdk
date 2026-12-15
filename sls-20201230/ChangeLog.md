2026-12-15 Version: 4.11.1
- Generated php 2020-12-30 for Sls.

2026-12-15 Version: 4.11.0
- Support API CreateApiKey.
- Support API CreateChat.
- Support API CreateCnameToken.
- Support API CreateContextModel.
- Support API CreateDataAgent.
- Support API CreateKafkaIngestion.
- Support API CreateResourceRecord.
- Support API CreateSourceModel.
- Support API CreateThread.
- Support API DeleteApiKey.
- Support API DeleteCname.
- Support API DeleteContextModel.
- Support API DeleteContextModelElement.
- Support API DeleteDataAgent.
- Support API DeleteKafkaIngestion.
- Support API DeleteLogs.
- Support API DeleteResourceRecord.
- Support API DeleteSourceModel.
- Support API DeleteSourceModelElement.
- Support API DeleteThread.
- Support API DisableApiKey.
- Support API EnableApiKey.
- Support API GetApiKey.
- Support API GetCnameToken.
- Support API GetContextModel.
- Support API GetDataAgent.
- Support API GetJobInstance.
- Support API GetResourceRecord.
- Support API GetSourceModelStatus.
- Support API GetThread.
- Support API GetThreadData.
- Support API ListApiKeys.
- Support API ListCname.
- Support API ListContextModels.
- Support API ListDataAgents.
- Support API ListJobInstances.
- Support API ListNextResourceRecord.
- Support API ListResourceRecord.
- Support API ListSourceModels.
- Support API ListThreads.
- Support API PutCname.
- Support API QueryContextModel.
- Support API QuerySourceModel.
- Support API RegenerateSourceModel.
- Support API UpdateApiKey.
- Support API UpdateContextModel.
- Support API UpdateDataAgent.
- Support API UpdateLogs.
- Support API UpdateResourceRecord.
- Support API UpdateThread.
- Support API UpsertContextModel.
- Support API UpsertResourceRecord.
- Support API UpsertSourceModel.
- Update API CreateMaterializedView: add request parameters body.shardCount.
- Update API CreateMetricStore: add request parameters body.encryptConf.
- Update API DeleteProject: add request parameters moveToRecycleBin.
- Update API GetLogs: add request parameters Accept-Encoding.
- Update API GetLogs: add request parameters body.
- Update API GetMaterializedView: add response parameters Body.createTime.
- Update API GetMaterializedView: add response parameters Body.shardCount.
- Update API GetMaterializedView: add response parameters Body.status.
- Update API GetMetricStore: add response parameters Body.encryptConf.
- Update API GetProject: add request parameters crossRegion.
- Update API MergeShard: add request parameters shardCount.
- Update API UpdateMetricStore: add request parameters body.encryptConf.


2026-06-12 Version: 4.10.1
- Update API CreateLogStore: add request parameters body.enableModify.
- Update API GetMaterializedView: add request parameters returnStatus.


2026-05-28 Version: 4.10.0
- Support API CreateAzureBlobIngestion.
- Support API CreateElasticsearchIngestion.
- Support API CreateGCSIngestion.
- Support API CreateMaterializedView.
- Support API DeleteAzureBlobIngestion.
- Support API DeleteElasticsearchIngestion.
- Support API DeleteMaterializedView.
- Support API GetAsyncSql.
- Support API GetAzureBlobIngestion.
- Support API GetElasticsearchIngestion.
- Support API GetGCSIngestion.
- Support API GetLogStoreConfig.
- Support API GetMaterializedView.
- Support API ListAzureBlobIngestion.
- Support API ListElasticsearchIngestions.
- Support API ListGCSIngestions.
- Support API ListMaterializedView.
- Support API ListMaterializedViews.
- Support API PutLogStoreConfig.
- Support API StartAzureBlobIngestion.
- Support API StartElasticsearchIngestion.
- Support API StartGCSIngestion.
- Support API StopAzureBlobIngestion.
- Support API StopElasticsearchIngestion.
- Support API StopGCSIngestion.
- Support API SubmitAsyncSql.
- Support API UpdateAzureBlobIngestion.
- Support API UpdateElasticsearchIngestion.
- Support API UpdateGCSIngestion.
- Support API UpdateMaterializedView.
- Update API CreateLogStore: add request parameters body.resourceGroupId.
- Update API CreateLogStore: add request parameters body.shardingPolicy.
- Update API CreateMetricStore: add request parameters body.appendMeta.
- Update API CreateMetricStore: add request parameters body.shardingPolicy.
- Update API DescribeRegions: add response parameters Body.regions.$.internalEndpoint.
- Update API GetLogsV2: add request parameters body.isAccurate.
- Update API GetMetricStore: add response parameters Body.appendMeta.
- Update API GetMetricStore: add response parameters Body.processorId.
- Update API GetMetricStore: add response parameters Body.shardingPolicy.
- Update API ListProject: add request parameters description.
- Update API UpdateLogStore: add request parameters body.shardingPolicy.
- Update API UpdateMetricStore: add request parameters body.appendMeta.
- Update API UpdateMetricStore: add request parameters body.shardingPolicy.


2025-09-11 Version: 4.9.0
- Support API CreateS3Ingestion.
- Support API DeleteS3Ingestion.
- Support API GetS3Ingestion.
- Support API ListS3Ingestions.
- Update API DescribeRegions: add response parameters Body.regions.$.dataRedundancyType.


2025-09-10 Version: 4.8.0
- Support API DeleteConsumeProcessor.
- Support API GetConsumeProcessor.
- Support API ListConsumeProcessors.
- Support API PutConsumeProcessor.
- Update API CreateLogtailPipelineConfig: add request parameters body.task.
- Update API ListLogtailPipelineConfig: add request parameters configType.
- Update API UpdateLogtailPipelineConfig: add request parameters body.task.


2025-06-10 Version: 4.7.3
- Generated php 2020-12-30 for Sls.

2025-06-09 Version: 4.7.2
- Generated php 2020-12-30 for Sls.

2025-06-09 Version: 4.7.1
- Update API CreateAgentInstanceConfig: add request parameters body.attributes.
- Update API CreateAgentInstanceConfig: add request parameters body.configType.
- Update API CreateAgentInstanceConfig: add request parameters body.grayConfigs.
- Update API DeleteAgentInstanceConfig: add request parameters configType.
- Update API DeleteAgentInstanceConfig: add request parameters attributes.
- Update API GetAgentInstanceConfig: add request parameters configType.
- Update API GetAgentInstanceConfig: add request parameters attributes.
- Update API GetAgentInstanceConfig: add response parameters Body.attributes.
- Update API GetAgentInstanceConfig: add response parameters Body.configType.
- Update API GetAgentInstanceConfig: add response parameters Body.grayConfigs.
- Update API ListAgentInstanceConfigs: add request parameters attributes.
- Update API ListAgentInstanceConfigs: add request parameters configType.
- Update API ListDashboard: add request parameters dashboardName.
- Update API ListDashboard: add request parameters displayName.
- Update API ListDashboard: add request parameters tags.
- Update API ListDashboard: add response parameters Body.dashboardItems.$.description.
- Update API UpdateAgentInstanceConfig: add request parameters configType.
- Update API UpdateAgentInstanceConfig: add request parameters attributes.
- Update API UpdateAgentInstanceConfig: add request parameters body.grayConfigs.


2024-12-09 Version: 4.7.0
- Support API CreateAgentInstanceConfig.
- Support API DeleteAgentInstanceConfig.
- Support API GetAgentInstanceConfig.
- Support API ListAgentInstanceConfigs.
- Support API UpdateAgentInstanceConfig.


2024-12-04 Version: 4.6.0
- Support API DescribeRegions.
- Support API PullLogs.
- Support API PutLogs.
- Support API UpdateLogStoreEncryption.
- Update API CreateMetricStore: update param project.
- Update API CreateMetricStore: update param body.
- Update API CreateSavedSearch: update param body.
- Update API GetDownloadJob: update response param.
- Update API GetLogsV2: update response param.
- Update API GetMetricStore: update param project.
- Update API GetMetricStoreMeteringMode: update param project.
- Update API GetMetricStoreMeteringMode: update response param.
- Update API ListDownloadJobs: update response param.
- Update API ListMetricStores: update param project.
- Update API ListMetricStores: update response param.
- Update API UpdateLogStore: update param body.
- Update API UpdateMetricStore: update param project.
- Update API UpdateMetricStore: update param body.
- Update API UpdateMetricStoreMeteringMode: update param project.


2024-09-02 Version: 4.5.1
- Update API CreateIndex: update param body.
- Update API GetIndex: update response param.
- Update API UpdateIndex: update param body.


2024-08-29 Version: 4.5.0
- Support API CreateMetricStore.
- Support API DeleteMetricStore.
- Support API GetMetricStore.
- Support API ListMetricStores.
- Support API UpdateMetricStore.
- Update API CreateLogStore: update param body.
- Update API UpdateLogStore: update param body.


2024-08-02 Version: 4.4.0
- Support API CreateDownloadJob.
- Support API DeleteDownloadJob.
- Support API GetDownloadJob.
- Support API ListDownloadJobs.


2024-07-25 Version: 4.3.2
- Update API ConsumerGroupUpdateCheckPoint: update param body.
- Update API CreateIndex: update param body.
- Update API DeleteCollectionPolicy: update response param.
- Update API GetCollectionPolicy: update response param.
- Update API GetIndex: update response param.
- Update API ListCollectionPolicies: add param centralProject.
- Update API ListCollectionPolicies: add param offset.
- Update API ListCollectionPolicies: add param size.
- Update API ListCollectionPolicies: update response param.
- Update API PutProjectTransferAcceleration: update param project.
- Update API PutProjectTransferAcceleration: update param body.
- Update API UpdateIndex: update param body.
- Update API UpsertCollectionPolicy: update param body.
- Update API UpsertCollectionPolicy: update response param.


2024-05-17 Version: 4.3.1
- Update API ListProject: add param fetchQuota.


2024-05-10 Version: 4.3.0
- Support API EnableScheduledSQL.
- Update API DisableScheduledSQL: update response param.
- Update API GetLogStoreMeteringMode: update response param.
- Update API GetMetricStoreMeteringMode: update response param.


2024-04-23 Version: 4.2.0
- Support API ConsumerGroupUpdateCheckPoint.
- Support API CreateStoreView.
- Support API DeleteStoreView.
- Support API DisableScheduledSQL.
- Support API GetMetricStoreMeteringMode.
- Support API GetStoreView.
- Support API GetStoreViewIndex.
- Support API ListStoreViews.
- Support API UpdateMetricStoreMeteringMode.
- Support API UpdateStoreView.
- Update API GetMLServiceResults: add param version.


2024-04-09 Version: 4.1.0
- Support API CreateETL.
- Support API CreateOSSExport.
- Support API CreateOSSHDFSExport.
- Support API CreateOSSIngestion.
- Support API CreateScheduledSQL.
- Support API CreateSqlInstance.
- Support API DeleteETL.
- Support API DeleteOSSExport.
- Support API DeleteOSSHDFSExport.
- Support API DeleteOSSIngestion.
- Support API DeleteScheduledSQL.
- Support API GetETL.
- Support API GetOSSExport.
- Support API GetOSSHDFSExport.
- Support API GetOSSIngestion.
- Support API GetScheduledSQL.
- Support API GetSlsService.
- Support API GetSqlInstance.
- Support API ListETLs.
- Support API ListOSSExports.
- Support API ListOSSHDFSExports.
- Support API ListOSSIngestions.
- Support API ListScheduledSQLs.
- Support API MergeShard.
- Support API OpenSlsService.
- Support API RefreshToken.
- Support API StartETL.
- Support API StartOSSExport.
- Support API StartOSSHDFSExport.
- Support API StartOSSIngestion.
- Support API StopETL.
- Support API StopOSSExport.
- Support API StopOSSHDFSExport.
- Support API StopOSSIngestion.
- Support API UpdateETL.
- Support API UpdateOSSExport.
- Support API UpdateOSSHDFSExport.
- Support API UpdateOSSIngestion.
- Support API UpdateScheduledSQL.
- Support API UpdateSqlInstance.
- Update API CreateAlert: add param body.
- Update API CreateAlert: update param project.
- Update API CreateAlert: update param body.
- Update API CreateAlert: update response param.
- Update API CreateTicket: add param accessTokenExpirationTime.
- Update API CreateTicket: add param expirationTime.
- Update API DeleteAlert: update param project.
- Update API DeleteAlert: update param alertName.
- Update API DeleteAlert: update response param.
- Update API DisableAlert: update param project.
- Update API DisableAlert: update param alertName.
- Update API DisableAlert: update response param.
- Update API EnableAlert: update param project.
- Update API EnableAlert: update param alertName.
- Update API EnableAlert: update response param.
- Update API GetAlert: update param project.
- Update API GetAlert: update param alertName.
- Update API GetAlert: update response param.
- Update API GetLogsV2: update param project.
- Update API GetLogsV2: update param logstore.
- Update API GetLogsV2: update param Accept-Encoding.
- Update API GetLogsV2: update param body.
- Update API GetLogsV2: update response param.
- Update API ListAlerts: update response param.
- Update API ListCollectionPolicies: update param pageNum.
- Update API ListExternalStore: update response param.
- Update API UpdateAlert: add param body.
- Update API UpdateAlert: update param project.
- Update API UpdateAlert: update param alertName.
- Update API UpdateAlert: update param body.
- Update API UpdateAlert: update response param.


2024-02-07 Version: 4.0.1
- Generated php 2020-12-30 for Sls.

2024-01-19 Version: 3.5.1
- Generated php 2020-12-30 for Sls.

2024-01-15 Version: 3.5.0
- Generated php 2020-12-30 for Sls.

2024-01-10 Version: 3.4.0
- Generated php 2020-12-30 for Sls.

2023-12-27 Version: 3.3.1
- Generated php 2020-12-30 for Sls.

2023-12-27 Version: 3.3.0
- Generated php 2020-12-30 for Sls.

2023-12-07 Version: 3.2.2
- Generated php 2020-12-30 for Sls.

2023-12-07 Version: 3.2.1
- Generated php 2020-12-30 for Sls.

2023-11-29 Version: 3.2.0
- Generated php 2020-12-30 for Sls.

2023-11-02 Version: 4.0.0
- Generated php 2020-12-30 for Sls.

2023-10-23 Version: 3.1.0
- Generated php 2020-12-30 for Sls.

2023-09-18 Version: 3.0.0
- Generated php 2020-12-30 for Sls.

2023-09-17 Version: 2.2.1
- Generated php 2020-12-30 for Sls.

2023-09-17 Version: 2.2.0
- Generated php 2020-12-30 for Sls.

2023-09-15 Version: 2.1.0
- Generated php 2020-12-30 for Sls.

2023-08-22 Version: 2.0.2
- Generated php 2020-12-30 for Sls.

2023-08-01 Version: 2.0.1
- Support config api.

2023-04-21 Version: 2.0.0
- Update project structure.

2023-04-21 Version: 1.5.5
- Incompatible changes update. 

2023-03-23 Version: 1.5.4
- Fix project api head.

2023-02-18 Version: 1.5.3
- Fix api pathname.

2023-02-17 Version: 1.5.3
- Fix api pathname.

2022-10-20 Version: 1.5.2
- Fix signature bug.

2022-09-15 Version: 1.5.1
- Fix signature bug.

2022-08-01 Version: 1.5.0
- Add resource Shipper.
- Add resource ExternalStore.

2022-07-20 Version: 1.4.1
- Generated php 2020-12-30 for Sls.

2022-07-12 Version: 1.4.0
- Add DeleteSavedsearch.
- Add EtlMeta.

2022-07-07 Version: 1.3.0
- Add Get Create Delete Update Logging.
- Add Update Get CheckPoint.
- Add ListMachines.
- Add Delete Create List Domain.
- Add ApplyConfigToMachineGroup.
- Add RemoveConfigFromMachineGroup.
- Add GetAppliedConfigs.

2022-07-06 Version: 1.2.0
- Rename config to LogtailConfig, fix conflict.
- Add Get Delete Create List Update MachineGroup.
- Add TagResources UnTagResources ListTagResources.

2022-07-06 Version: 1.1.1
- Rename config to LogtailConfig, fix conflict.

2022-07-05 Version: 1.1.0
- Add SplitShard, MergeShard, ListShards.
- Add getLogs, getContextLogs.
- Add getCursorTime, getCursor.

2022-02-22 Version: 1.0.2
- Generated php 2020-12-30 for Sls.

2021-12-31 Version: 1.0.1
- Generated php 2020-12-30 for Sls.

2021-12-20 Version: 1.0.0
- Generated php 2020-12-30 for Sls.

2021-12-20 Version: 1.0.0
- Generated php 2020-12-30 for Sls.

