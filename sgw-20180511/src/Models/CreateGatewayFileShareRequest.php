<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayFileShareRequest\bucketInfos;

class CreateGatewayFileShareRequest extends Model
{
    /**
     * @var bool
     */
    public $accessBasedEnumeration;

    /**
     * @var int
     */
    public $backendLimit;

    /**
     * @var string
     */
    public $bindIPAddr;

    /**
     * @var bool
     */
    public $browsable;

    /**
     * @var bucketInfos[]
     */
    public $bucketInfos;

    /**
     * @var bool
     */
    public $bucketStub;

    /**
     * @var bool
     */
    public $bypassCacheRead;

    /**
     * @var string
     */
    public $cacheMode;

    /**
     * @var string
     */
    public $clientSideCmk;

    /**
     * @var bool
     */
    public $clientSideEncryption;

    /**
     * @var bool
     */
    public $directIO;

    /**
     * @var int
     */
    public $downloadLimit;

    /**
     * @var bool
     */
    public $fastReclaim;

    /**
     * @var int
     */
    public $frontendLimit;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var bool
     */
    public $ignoreDelete;

    /**
     * @var bool
     */
    public $inPlace;

    /**
     * @var int
     */
    public $kmsRotatePeriod;

    /**
     * @var int
     */
    public $lagPeriod;

    /**
     * @var string
     */
    public $localFilePath;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $nfsV4Optimization;

    /**
     * @var string
     */
    public $ossBucketName;

    /**
     * @var string
     */
    public $ossBucketRegionId;

    /**
     * @var bool
     */
    public $ossBucketSsl;

    /**
     * @var string
     */
    public $ossEndpoint;

    /**
     * @var string
     */
    public $partialSyncPaths;

    /**
     * @var string
     */
    public $pathPrefix;

    /**
     * @var int
     */
    public $pollingInterval;

    /**
     * @var string
     */
    public $readOnlyClientList;

    /**
     * @var string
     */
    public $readOnlyUserList;

    /**
     * @var string
     */
    public $readWriteClientList;

    /**
     * @var string
     */
    public $readWriteUserList;

    /**
     * @var bool
     */
    public $remoteSync;

    /**
     * @var bool
     */
    public $remoteSyncDownload;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $serverSideAlgorithm;

    /**
     * @var string
     */
    public $serverSideCmk;

    /**
     * @var bool
     */
    public $serverSideEncryption;

    /**
     * @var string
     */
    public $shareProtocol;

    /**
     * @var string
     */
    public $squash;

    /**
     * @var bool
     */
    public $supportArchive;

    /**
     * @var bool
     */
    public $transferAcceleration;

    /**
     * @var bool
     */
    public $windowsAcl;
    protected $_name = [
        'accessBasedEnumeration' => 'AccessBasedEnumeration',
        'backendLimit' => 'BackendLimit',
        'bindIPAddr' => 'BindIPAddr',
        'browsable' => 'Browsable',
        'bucketInfos' => 'BucketInfos',
        'bucketStub' => 'BucketStub',
        'bypassCacheRead' => 'BypassCacheRead',
        'cacheMode' => 'CacheMode',
        'clientSideCmk' => 'ClientSideCmk',
        'clientSideEncryption' => 'ClientSideEncryption',
        'directIO' => 'DirectIO',
        'downloadLimit' => 'DownloadLimit',
        'fastReclaim' => 'FastReclaim',
        'frontendLimit' => 'FrontendLimit',
        'gatewayId' => 'GatewayId',
        'ignoreDelete' => 'IgnoreDelete',
        'inPlace' => 'InPlace',
        'kmsRotatePeriod' => 'KmsRotatePeriod',
        'lagPeriod' => 'LagPeriod',
        'localFilePath' => 'LocalFilePath',
        'name' => 'Name',
        'nfsV4Optimization' => 'NfsV4Optimization',
        'ossBucketName' => 'OssBucketName',
        'ossBucketRegionId' => 'OssBucketRegionId',
        'ossBucketSsl' => 'OssBucketSsl',
        'ossEndpoint' => 'OssEndpoint',
        'partialSyncPaths' => 'PartialSyncPaths',
        'pathPrefix' => 'PathPrefix',
        'pollingInterval' => 'PollingInterval',
        'readOnlyClientList' => 'ReadOnlyClientList',
        'readOnlyUserList' => 'ReadOnlyUserList',
        'readWriteClientList' => 'ReadWriteClientList',
        'readWriteUserList' => 'ReadWriteUserList',
        'remoteSync' => 'RemoteSync',
        'remoteSyncDownload' => 'RemoteSyncDownload',
        'securityToken' => 'SecurityToken',
        'serverSideAlgorithm' => 'ServerSideAlgorithm',
        'serverSideCmk' => 'ServerSideCmk',
        'serverSideEncryption' => 'ServerSideEncryption',
        'shareProtocol' => 'ShareProtocol',
        'squash' => 'Squash',
        'supportArchive' => 'SupportArchive',
        'transferAcceleration' => 'TransferAcceleration',
        'windowsAcl' => 'WindowsAcl',
    ];

    public function validate()
    {
        if (\is_array($this->bucketInfos)) {
            Model::validateArray($this->bucketInfos);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessBasedEnumeration) {
            $res['AccessBasedEnumeration'] = $this->accessBasedEnumeration;
        }

        if (null !== $this->backendLimit) {
            $res['BackendLimit'] = $this->backendLimit;
        }

        if (null !== $this->bindIPAddr) {
            $res['BindIPAddr'] = $this->bindIPAddr;
        }

        if (null !== $this->browsable) {
            $res['Browsable'] = $this->browsable;
        }

        if (null !== $this->bucketInfos) {
            if (\is_array($this->bucketInfos)) {
                $res['BucketInfos'] = [];
                $n1 = 0;
                foreach ($this->bucketInfos as $item1) {
                    $res['BucketInfos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bucketStub) {
            $res['BucketStub'] = $this->bucketStub;
        }

        if (null !== $this->bypassCacheRead) {
            $res['BypassCacheRead'] = $this->bypassCacheRead;
        }

        if (null !== $this->cacheMode) {
            $res['CacheMode'] = $this->cacheMode;
        }

        if (null !== $this->clientSideCmk) {
            $res['ClientSideCmk'] = $this->clientSideCmk;
        }

        if (null !== $this->clientSideEncryption) {
            $res['ClientSideEncryption'] = $this->clientSideEncryption;
        }

        if (null !== $this->directIO) {
            $res['DirectIO'] = $this->directIO;
        }

        if (null !== $this->downloadLimit) {
            $res['DownloadLimit'] = $this->downloadLimit;
        }

        if (null !== $this->fastReclaim) {
            $res['FastReclaim'] = $this->fastReclaim;
        }

        if (null !== $this->frontendLimit) {
            $res['FrontendLimit'] = $this->frontendLimit;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->ignoreDelete) {
            $res['IgnoreDelete'] = $this->ignoreDelete;
        }

        if (null !== $this->inPlace) {
            $res['InPlace'] = $this->inPlace;
        }

        if (null !== $this->kmsRotatePeriod) {
            $res['KmsRotatePeriod'] = $this->kmsRotatePeriod;
        }

        if (null !== $this->lagPeriod) {
            $res['LagPeriod'] = $this->lagPeriod;
        }

        if (null !== $this->localFilePath) {
            $res['LocalFilePath'] = $this->localFilePath;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nfsV4Optimization) {
            $res['NfsV4Optimization'] = $this->nfsV4Optimization;
        }

        if (null !== $this->ossBucketName) {
            $res['OssBucketName'] = $this->ossBucketName;
        }

        if (null !== $this->ossBucketRegionId) {
            $res['OssBucketRegionId'] = $this->ossBucketRegionId;
        }

        if (null !== $this->ossBucketSsl) {
            $res['OssBucketSsl'] = $this->ossBucketSsl;
        }

        if (null !== $this->ossEndpoint) {
            $res['OssEndpoint'] = $this->ossEndpoint;
        }

        if (null !== $this->partialSyncPaths) {
            $res['PartialSyncPaths'] = $this->partialSyncPaths;
        }

        if (null !== $this->pathPrefix) {
            $res['PathPrefix'] = $this->pathPrefix;
        }

        if (null !== $this->pollingInterval) {
            $res['PollingInterval'] = $this->pollingInterval;
        }

        if (null !== $this->readOnlyClientList) {
            $res['ReadOnlyClientList'] = $this->readOnlyClientList;
        }

        if (null !== $this->readOnlyUserList) {
            $res['ReadOnlyUserList'] = $this->readOnlyUserList;
        }

        if (null !== $this->readWriteClientList) {
            $res['ReadWriteClientList'] = $this->readWriteClientList;
        }

        if (null !== $this->readWriteUserList) {
            $res['ReadWriteUserList'] = $this->readWriteUserList;
        }

        if (null !== $this->remoteSync) {
            $res['RemoteSync'] = $this->remoteSync;
        }

        if (null !== $this->remoteSyncDownload) {
            $res['RemoteSyncDownload'] = $this->remoteSyncDownload;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->serverSideAlgorithm) {
            $res['ServerSideAlgorithm'] = $this->serverSideAlgorithm;
        }

        if (null !== $this->serverSideCmk) {
            $res['ServerSideCmk'] = $this->serverSideCmk;
        }

        if (null !== $this->serverSideEncryption) {
            $res['ServerSideEncryption'] = $this->serverSideEncryption;
        }

        if (null !== $this->shareProtocol) {
            $res['ShareProtocol'] = $this->shareProtocol;
        }

        if (null !== $this->squash) {
            $res['Squash'] = $this->squash;
        }

        if (null !== $this->supportArchive) {
            $res['SupportArchive'] = $this->supportArchive;
        }

        if (null !== $this->transferAcceleration) {
            $res['TransferAcceleration'] = $this->transferAcceleration;
        }

        if (null !== $this->windowsAcl) {
            $res['WindowsAcl'] = $this->windowsAcl;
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
        if (isset($map['AccessBasedEnumeration'])) {
            $model->accessBasedEnumeration = $map['AccessBasedEnumeration'];
        }

        if (isset($map['BackendLimit'])) {
            $model->backendLimit = $map['BackendLimit'];
        }

        if (isset($map['BindIPAddr'])) {
            $model->bindIPAddr = $map['BindIPAddr'];
        }

        if (isset($map['Browsable'])) {
            $model->browsable = $map['Browsable'];
        }

        if (isset($map['BucketInfos'])) {
            if (!empty($map['BucketInfos'])) {
                $model->bucketInfos = [];
                $n1 = 0;
                foreach ($map['BucketInfos'] as $item1) {
                    $model->bucketInfos[$n1] = bucketInfos::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['BucketStub'])) {
            $model->bucketStub = $map['BucketStub'];
        }

        if (isset($map['BypassCacheRead'])) {
            $model->bypassCacheRead = $map['BypassCacheRead'];
        }

        if (isset($map['CacheMode'])) {
            $model->cacheMode = $map['CacheMode'];
        }

        if (isset($map['ClientSideCmk'])) {
            $model->clientSideCmk = $map['ClientSideCmk'];
        }

        if (isset($map['ClientSideEncryption'])) {
            $model->clientSideEncryption = $map['ClientSideEncryption'];
        }

        if (isset($map['DirectIO'])) {
            $model->directIO = $map['DirectIO'];
        }

        if (isset($map['DownloadLimit'])) {
            $model->downloadLimit = $map['DownloadLimit'];
        }

        if (isset($map['FastReclaim'])) {
            $model->fastReclaim = $map['FastReclaim'];
        }

        if (isset($map['FrontendLimit'])) {
            $model->frontendLimit = $map['FrontendLimit'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['IgnoreDelete'])) {
            $model->ignoreDelete = $map['IgnoreDelete'];
        }

        if (isset($map['InPlace'])) {
            $model->inPlace = $map['InPlace'];
        }

        if (isset($map['KmsRotatePeriod'])) {
            $model->kmsRotatePeriod = $map['KmsRotatePeriod'];
        }

        if (isset($map['LagPeriod'])) {
            $model->lagPeriod = $map['LagPeriod'];
        }

        if (isset($map['LocalFilePath'])) {
            $model->localFilePath = $map['LocalFilePath'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NfsV4Optimization'])) {
            $model->nfsV4Optimization = $map['NfsV4Optimization'];
        }

        if (isset($map['OssBucketName'])) {
            $model->ossBucketName = $map['OssBucketName'];
        }

        if (isset($map['OssBucketRegionId'])) {
            $model->ossBucketRegionId = $map['OssBucketRegionId'];
        }

        if (isset($map['OssBucketSsl'])) {
            $model->ossBucketSsl = $map['OssBucketSsl'];
        }

        if (isset($map['OssEndpoint'])) {
            $model->ossEndpoint = $map['OssEndpoint'];
        }

        if (isset($map['PartialSyncPaths'])) {
            $model->partialSyncPaths = $map['PartialSyncPaths'];
        }

        if (isset($map['PathPrefix'])) {
            $model->pathPrefix = $map['PathPrefix'];
        }

        if (isset($map['PollingInterval'])) {
            $model->pollingInterval = $map['PollingInterval'];
        }

        if (isset($map['ReadOnlyClientList'])) {
            $model->readOnlyClientList = $map['ReadOnlyClientList'];
        }

        if (isset($map['ReadOnlyUserList'])) {
            $model->readOnlyUserList = $map['ReadOnlyUserList'];
        }

        if (isset($map['ReadWriteClientList'])) {
            $model->readWriteClientList = $map['ReadWriteClientList'];
        }

        if (isset($map['ReadWriteUserList'])) {
            $model->readWriteUserList = $map['ReadWriteUserList'];
        }

        if (isset($map['RemoteSync'])) {
            $model->remoteSync = $map['RemoteSync'];
        }

        if (isset($map['RemoteSyncDownload'])) {
            $model->remoteSyncDownload = $map['RemoteSyncDownload'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['ServerSideAlgorithm'])) {
            $model->serverSideAlgorithm = $map['ServerSideAlgorithm'];
        }

        if (isset($map['ServerSideCmk'])) {
            $model->serverSideCmk = $map['ServerSideCmk'];
        }

        if (isset($map['ServerSideEncryption'])) {
            $model->serverSideEncryption = $map['ServerSideEncryption'];
        }

        if (isset($map['ShareProtocol'])) {
            $model->shareProtocol = $map['ShareProtocol'];
        }

        if (isset($map['Squash'])) {
            $model->squash = $map['Squash'];
        }

        if (isset($map['SupportArchive'])) {
            $model->supportArchive = $map['SupportArchive'];
        }

        if (isset($map['TransferAcceleration'])) {
            $model->transferAcceleration = $map['TransferAcceleration'];
        }

        if (isset($map['WindowsAcl'])) {
            $model->windowsAcl = $map['WindowsAcl'];
        }

        return $model;
    }
}
