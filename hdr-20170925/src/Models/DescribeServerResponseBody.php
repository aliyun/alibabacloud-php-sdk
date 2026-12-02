<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class DescribeServerResponseBody extends Model
{
    /**
     * @var int
     */
    public $agentPort;

    /**
     * @var string
     */
    public $agentVersion;

    /**
     * @var string
     */
    public $alias;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $connectionStatus;

    /**
     * @var bool
     */
    public $consistent;

    /**
     * @var int
     */
    public $cpu;

    /**
     * @var string
     */
    public $crashConsistentPointPolicy;

    /**
     * @var string
     */
    public $disks;

    /**
     * @var string
     */
    public $errno;

    /**
     * @var int
     */
    public $fullSyncCurrentSize;

    /**
     * @var int
     */
    public $fullSyncProgress;

    /**
     * @var int
     */
    public $fullSyncStartTime;

    /**
     * @var int
     */
    public $fullSyncTotalSize;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var int
     */
    public $incrementalSyncStartTime;

    /**
     * @var string
     */
    public $ipAddress;

    /**
     * @var string
     */
    public $latestRecoveryPointTime;

    /**
     * @var int
     */
    public $memory;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $operations;

    /**
     * @var string
     */
    public $originalInstanceId;

    /**
     * @var string
     */
    public $osDetail;

    /**
     * @var string
     */
    public $osType;

    /**
     * @var string
     */
    public $primarySiteId;

    /**
     * @var string
     */
    public $recoveredInstanceId;

    /**
     * @var string
     */
    public $recoveredIpAddress;

    /**
     * @var int
     */
    public $recoveryCpu;

    /**
     * @var string
     */
    public $recoveryEssdPerformanceLevel;

    /**
     * @var string
     */
    public $recoveryInstanceName;

    /**
     * @var string
     */
    public $recoveryInstanceType;

    /**
     * @var string
     */
    public $recoveryIpAddress;

    /**
     * @var int
     */
    public $recoveryMemory;

    /**
     * @var string
     */
    public $recoveryNetwork;

    /**
     * @var string
     */
    public $recoveryPostScriptContent;

    /**
     * @var string
     */
    public $recoveryPostScriptType;

    /**
     * @var bool
     */
    public $recoveryReserveIp;

    /**
     * @var bool
     */
    public $recoveryUseDhcp;

    /**
     * @var bool
     */
    public $recoveryUseEssd;

    /**
     * @var bool
     */
    public $recoveryUseSsd;

    /**
     * @var string
     */
    public $replicationInfrastructureId;

    /**
     * @var string
     */
    public $replicationInfrastructureType;

    /**
     * @var string
     */
    public $replicationNetwork;

    /**
     * @var bool
     */
    public $replicationUseDhcp;

    /**
     * @var bool
     */
    public $replicationUseEssd;

    /**
     * @var bool
     */
    public $replicationUseOriginalInstance;

    /**
     * @var bool
     */
    public $replicationUseSsd;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $rpo;

    /**
     * @var string
     */
    public $secondarySiteId;

    /**
     * @var string
     */
    public $serverId;

    /**
     * @var string
     */
    public $sourceGatewayVersion;

    /**
     * @var string
     */
    public $status;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var string
     */
    public $targetGatewayVersion;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $testFailoverStatus;

    /**
     * @var string
     */
    public $testRecoveredInstanceId;

    /**
     * @var string
     */
    public $testRecoveredInstanceName;

    /**
     * @var string
     */
    public $testRecoveredIpAddress;
    protected $_name = [
        'agentPort' => 'AgentPort',
        'agentVersion' => 'AgentVersion',
        'alias' => 'Alias',
        'code' => 'Code',
        'connectionStatus' => 'ConnectionStatus',
        'consistent' => 'Consistent',
        'cpu' => 'Cpu',
        'crashConsistentPointPolicy' => 'CrashConsistentPointPolicy',
        'disks' => 'Disks',
        'errno' => 'Errno',
        'fullSyncCurrentSize' => 'FullSyncCurrentSize',
        'fullSyncProgress' => 'FullSyncProgress',
        'fullSyncStartTime' => 'FullSyncStartTime',
        'fullSyncTotalSize' => 'FullSyncTotalSize',
        'hostname' => 'Hostname',
        'incrementalSyncStartTime' => 'IncrementalSyncStartTime',
        'ipAddress' => 'IpAddress',
        'latestRecoveryPointTime' => 'LatestRecoveryPointTime',
        'memory' => 'Memory',
        'message' => 'Message',
        'operations' => 'Operations',
        'originalInstanceId' => 'OriginalInstanceId',
        'osDetail' => 'OsDetail',
        'osType' => 'OsType',
        'primarySiteId' => 'PrimarySiteId',
        'recoveredInstanceId' => 'RecoveredInstanceId',
        'recoveredIpAddress' => 'RecoveredIpAddress',
        'recoveryCpu' => 'RecoveryCpu',
        'recoveryEssdPerformanceLevel' => 'RecoveryEssdPerformanceLevel',
        'recoveryInstanceName' => 'RecoveryInstanceName',
        'recoveryInstanceType' => 'RecoveryInstanceType',
        'recoveryIpAddress' => 'RecoveryIpAddress',
        'recoveryMemory' => 'RecoveryMemory',
        'recoveryNetwork' => 'RecoveryNetwork',
        'recoveryPostScriptContent' => 'RecoveryPostScriptContent',
        'recoveryPostScriptType' => 'RecoveryPostScriptType',
        'recoveryReserveIp' => 'RecoveryReserveIp',
        'recoveryUseDhcp' => 'RecoveryUseDhcp',
        'recoveryUseEssd' => 'RecoveryUseEssd',
        'recoveryUseSsd' => 'RecoveryUseSsd',
        'replicationInfrastructureId' => 'ReplicationInfrastructureId',
        'replicationInfrastructureType' => 'ReplicationInfrastructureType',
        'replicationNetwork' => 'ReplicationNetwork',
        'replicationUseDhcp' => 'ReplicationUseDhcp',
        'replicationUseEssd' => 'ReplicationUseEssd',
        'replicationUseOriginalInstance' => 'ReplicationUseOriginalInstance',
        'replicationUseSsd' => 'ReplicationUseSsd',
        'requestId' => 'RequestId',
        'rpo' => 'Rpo',
        'secondarySiteId' => 'SecondarySiteId',
        'serverId' => 'ServerId',
        'sourceGatewayVersion' => 'SourceGatewayVersion',
        'status' => 'Status',
        'success' => 'Success',
        'targetGatewayVersion' => 'TargetGatewayVersion',
        'taskId' => 'TaskId',
        'testFailoverStatus' => 'TestFailoverStatus',
        'testRecoveredInstanceId' => 'TestRecoveredInstanceId',
        'testRecoveredInstanceName' => 'TestRecoveredInstanceName',
        'testRecoveredIpAddress' => 'TestRecoveredIpAddress',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentPort) {
            $res['AgentPort'] = $this->agentPort;
        }

        if (null !== $this->agentVersion) {
            $res['AgentVersion'] = $this->agentVersion;
        }

        if (null !== $this->alias) {
            $res['Alias'] = $this->alias;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->connectionStatus) {
            $res['ConnectionStatus'] = $this->connectionStatus;
        }

        if (null !== $this->consistent) {
            $res['Consistent'] = $this->consistent;
        }

        if (null !== $this->cpu) {
            $res['Cpu'] = $this->cpu;
        }

        if (null !== $this->crashConsistentPointPolicy) {
            $res['CrashConsistentPointPolicy'] = $this->crashConsistentPointPolicy;
        }

        if (null !== $this->disks) {
            $res['Disks'] = $this->disks;
        }

        if (null !== $this->errno) {
            $res['Errno'] = $this->errno;
        }

        if (null !== $this->fullSyncCurrentSize) {
            $res['FullSyncCurrentSize'] = $this->fullSyncCurrentSize;
        }

        if (null !== $this->fullSyncProgress) {
            $res['FullSyncProgress'] = $this->fullSyncProgress;
        }

        if (null !== $this->fullSyncStartTime) {
            $res['FullSyncStartTime'] = $this->fullSyncStartTime;
        }

        if (null !== $this->fullSyncTotalSize) {
            $res['FullSyncTotalSize'] = $this->fullSyncTotalSize;
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->incrementalSyncStartTime) {
            $res['IncrementalSyncStartTime'] = $this->incrementalSyncStartTime;
        }

        if (null !== $this->ipAddress) {
            $res['IpAddress'] = $this->ipAddress;
        }

        if (null !== $this->latestRecoveryPointTime) {
            $res['LatestRecoveryPointTime'] = $this->latestRecoveryPointTime;
        }

        if (null !== $this->memory) {
            $res['Memory'] = $this->memory;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->operations) {
            $res['Operations'] = $this->operations;
        }

        if (null !== $this->originalInstanceId) {
            $res['OriginalInstanceId'] = $this->originalInstanceId;
        }

        if (null !== $this->osDetail) {
            $res['OsDetail'] = $this->osDetail;
        }

        if (null !== $this->osType) {
            $res['OsType'] = $this->osType;
        }

        if (null !== $this->primarySiteId) {
            $res['PrimarySiteId'] = $this->primarySiteId;
        }

        if (null !== $this->recoveredInstanceId) {
            $res['RecoveredInstanceId'] = $this->recoveredInstanceId;
        }

        if (null !== $this->recoveredIpAddress) {
            $res['RecoveredIpAddress'] = $this->recoveredIpAddress;
        }

        if (null !== $this->recoveryCpu) {
            $res['RecoveryCpu'] = $this->recoveryCpu;
        }

        if (null !== $this->recoveryEssdPerformanceLevel) {
            $res['RecoveryEssdPerformanceLevel'] = $this->recoveryEssdPerformanceLevel;
        }

        if (null !== $this->recoveryInstanceName) {
            $res['RecoveryInstanceName'] = $this->recoveryInstanceName;
        }

        if (null !== $this->recoveryInstanceType) {
            $res['RecoveryInstanceType'] = $this->recoveryInstanceType;
        }

        if (null !== $this->recoveryIpAddress) {
            $res['RecoveryIpAddress'] = $this->recoveryIpAddress;
        }

        if (null !== $this->recoveryMemory) {
            $res['RecoveryMemory'] = $this->recoveryMemory;
        }

        if (null !== $this->recoveryNetwork) {
            $res['RecoveryNetwork'] = $this->recoveryNetwork;
        }

        if (null !== $this->recoveryPostScriptContent) {
            $res['RecoveryPostScriptContent'] = $this->recoveryPostScriptContent;
        }

        if (null !== $this->recoveryPostScriptType) {
            $res['RecoveryPostScriptType'] = $this->recoveryPostScriptType;
        }

        if (null !== $this->recoveryReserveIp) {
            $res['RecoveryReserveIp'] = $this->recoveryReserveIp;
        }

        if (null !== $this->recoveryUseDhcp) {
            $res['RecoveryUseDhcp'] = $this->recoveryUseDhcp;
        }

        if (null !== $this->recoveryUseEssd) {
            $res['RecoveryUseEssd'] = $this->recoveryUseEssd;
        }

        if (null !== $this->recoveryUseSsd) {
            $res['RecoveryUseSsd'] = $this->recoveryUseSsd;
        }

        if (null !== $this->replicationInfrastructureId) {
            $res['ReplicationInfrastructureId'] = $this->replicationInfrastructureId;
        }

        if (null !== $this->replicationInfrastructureType) {
            $res['ReplicationInfrastructureType'] = $this->replicationInfrastructureType;
        }

        if (null !== $this->replicationNetwork) {
            $res['ReplicationNetwork'] = $this->replicationNetwork;
        }

        if (null !== $this->replicationUseDhcp) {
            $res['ReplicationUseDhcp'] = $this->replicationUseDhcp;
        }

        if (null !== $this->replicationUseEssd) {
            $res['ReplicationUseEssd'] = $this->replicationUseEssd;
        }

        if (null !== $this->replicationUseOriginalInstance) {
            $res['ReplicationUseOriginalInstance'] = $this->replicationUseOriginalInstance;
        }

        if (null !== $this->replicationUseSsd) {
            $res['ReplicationUseSsd'] = $this->replicationUseSsd;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->rpo) {
            $res['Rpo'] = $this->rpo;
        }

        if (null !== $this->secondarySiteId) {
            $res['SecondarySiteId'] = $this->secondarySiteId;
        }

        if (null !== $this->serverId) {
            $res['ServerId'] = $this->serverId;
        }

        if (null !== $this->sourceGatewayVersion) {
            $res['SourceGatewayVersion'] = $this->sourceGatewayVersion;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->targetGatewayVersion) {
            $res['TargetGatewayVersion'] = $this->targetGatewayVersion;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->testFailoverStatus) {
            $res['TestFailoverStatus'] = $this->testFailoverStatus;
        }

        if (null !== $this->testRecoveredInstanceId) {
            $res['TestRecoveredInstanceId'] = $this->testRecoveredInstanceId;
        }

        if (null !== $this->testRecoveredInstanceName) {
            $res['TestRecoveredInstanceName'] = $this->testRecoveredInstanceName;
        }

        if (null !== $this->testRecoveredIpAddress) {
            $res['TestRecoveredIpAddress'] = $this->testRecoveredIpAddress;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['AgentPort'])) {
            $model->agentPort = $map['AgentPort'];
        }

        if (isset($map['AgentVersion'])) {
            $model->agentVersion = $map['AgentVersion'];
        }

        if (isset($map['Alias'])) {
            $model->alias = $map['Alias'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['ConnectionStatus'])) {
            $model->connectionStatus = $map['ConnectionStatus'];
        }

        if (isset($map['Consistent'])) {
            $model->consistent = $map['Consistent'];
        }

        if (isset($map['Cpu'])) {
            $model->cpu = $map['Cpu'];
        }

        if (isset($map['CrashConsistentPointPolicy'])) {
            $model->crashConsistentPointPolicy = $map['CrashConsistentPointPolicy'];
        }

        if (isset($map['Disks'])) {
            $model->disks = $map['Disks'];
        }

        if (isset($map['Errno'])) {
            $model->errno = $map['Errno'];
        }

        if (isset($map['FullSyncCurrentSize'])) {
            $model->fullSyncCurrentSize = $map['FullSyncCurrentSize'];
        }

        if (isset($map['FullSyncProgress'])) {
            $model->fullSyncProgress = $map['FullSyncProgress'];
        }

        if (isset($map['FullSyncStartTime'])) {
            $model->fullSyncStartTime = $map['FullSyncStartTime'];
        }

        if (isset($map['FullSyncTotalSize'])) {
            $model->fullSyncTotalSize = $map['FullSyncTotalSize'];
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['IncrementalSyncStartTime'])) {
            $model->incrementalSyncStartTime = $map['IncrementalSyncStartTime'];
        }

        if (isset($map['IpAddress'])) {
            $model->ipAddress = $map['IpAddress'];
        }

        if (isset($map['LatestRecoveryPointTime'])) {
            $model->latestRecoveryPointTime = $map['LatestRecoveryPointTime'];
        }

        if (isset($map['Memory'])) {
            $model->memory = $map['Memory'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['Operations'])) {
            $model->operations = $map['Operations'];
        }

        if (isset($map['OriginalInstanceId'])) {
            $model->originalInstanceId = $map['OriginalInstanceId'];
        }

        if (isset($map['OsDetail'])) {
            $model->osDetail = $map['OsDetail'];
        }

        if (isset($map['OsType'])) {
            $model->osType = $map['OsType'];
        }

        if (isset($map['PrimarySiteId'])) {
            $model->primarySiteId = $map['PrimarySiteId'];
        }

        if (isset($map['RecoveredInstanceId'])) {
            $model->recoveredInstanceId = $map['RecoveredInstanceId'];
        }

        if (isset($map['RecoveredIpAddress'])) {
            $model->recoveredIpAddress = $map['RecoveredIpAddress'];
        }

        if (isset($map['RecoveryCpu'])) {
            $model->recoveryCpu = $map['RecoveryCpu'];
        }

        if (isset($map['RecoveryEssdPerformanceLevel'])) {
            $model->recoveryEssdPerformanceLevel = $map['RecoveryEssdPerformanceLevel'];
        }

        if (isset($map['RecoveryInstanceName'])) {
            $model->recoveryInstanceName = $map['RecoveryInstanceName'];
        }

        if (isset($map['RecoveryInstanceType'])) {
            $model->recoveryInstanceType = $map['RecoveryInstanceType'];
        }

        if (isset($map['RecoveryIpAddress'])) {
            $model->recoveryIpAddress = $map['RecoveryIpAddress'];
        }

        if (isset($map['RecoveryMemory'])) {
            $model->recoveryMemory = $map['RecoveryMemory'];
        }

        if (isset($map['RecoveryNetwork'])) {
            $model->recoveryNetwork = $map['RecoveryNetwork'];
        }

        if (isset($map['RecoveryPostScriptContent'])) {
            $model->recoveryPostScriptContent = $map['RecoveryPostScriptContent'];
        }

        if (isset($map['RecoveryPostScriptType'])) {
            $model->recoveryPostScriptType = $map['RecoveryPostScriptType'];
        }

        if (isset($map['RecoveryReserveIp'])) {
            $model->recoveryReserveIp = $map['RecoveryReserveIp'];
        }

        if (isset($map['RecoveryUseDhcp'])) {
            $model->recoveryUseDhcp = $map['RecoveryUseDhcp'];
        }

        if (isset($map['RecoveryUseEssd'])) {
            $model->recoveryUseEssd = $map['RecoveryUseEssd'];
        }

        if (isset($map['RecoveryUseSsd'])) {
            $model->recoveryUseSsd = $map['RecoveryUseSsd'];
        }

        if (isset($map['ReplicationInfrastructureId'])) {
            $model->replicationInfrastructureId = $map['ReplicationInfrastructureId'];
        }

        if (isset($map['ReplicationInfrastructureType'])) {
            $model->replicationInfrastructureType = $map['ReplicationInfrastructureType'];
        }

        if (isset($map['ReplicationNetwork'])) {
            $model->replicationNetwork = $map['ReplicationNetwork'];
        }

        if (isset($map['ReplicationUseDhcp'])) {
            $model->replicationUseDhcp = $map['ReplicationUseDhcp'];
        }

        if (isset($map['ReplicationUseEssd'])) {
            $model->replicationUseEssd = $map['ReplicationUseEssd'];
        }

        if (isset($map['ReplicationUseOriginalInstance'])) {
            $model->replicationUseOriginalInstance = $map['ReplicationUseOriginalInstance'];
        }

        if (isset($map['ReplicationUseSsd'])) {
            $model->replicationUseSsd = $map['ReplicationUseSsd'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Rpo'])) {
            $model->rpo = $map['Rpo'];
        }

        if (isset($map['SecondarySiteId'])) {
            $model->secondarySiteId = $map['SecondarySiteId'];
        }

        if (isset($map['ServerId'])) {
            $model->serverId = $map['ServerId'];
        }

        if (isset($map['SourceGatewayVersion'])) {
            $model->sourceGatewayVersion = $map['SourceGatewayVersion'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['TargetGatewayVersion'])) {
            $model->targetGatewayVersion = $map['TargetGatewayVersion'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TestFailoverStatus'])) {
            $model->testFailoverStatus = $map['TestFailoverStatus'];
        }

        if (isset($map['TestRecoveredInstanceId'])) {
            $model->testRecoveredInstanceId = $map['TestRecoveredInstanceId'];
        }

        if (isset($map['TestRecoveredInstanceName'])) {
            $model->testRecoveredInstanceName = $map['TestRecoveredInstanceName'];
        }

        if (isset($map['TestRecoveredIpAddress'])) {
            $model->testRecoveredIpAddress = $map['TestRecoveredIpAddress'];
        }

        return $model;
    }
}
