<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayBlockVolumesResponseBody\blockVolumes;

use AlibabaCloud\Dara\Model;

class blockVolume extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var string
     */
    public $cacheMode;

    /**
     * @var bool
     */
    public $chapEnabled;

    /**
     * @var string
     */
    public $chapInUser;

    /**
     * @var int
     */
    public $chunkSize;

    /**
     * @var string
     */
    public $diskId;

    /**
     * @var string
     */
    public $diskType;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $indexId;

    /**
     * @var string
     */
    public $localPath;

    /**
     * @var int
     */
    public $lunId;

    /**
     * @var string
     */
    public $name;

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
     * @var int
     */
    public $port;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var int
     */
    public $size;

    /**
     * @var string
     */
    public $state;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $target;

    /**
     * @var int
     */
    public $totalDownload;

    /**
     * @var int
     */
    public $totalUpload;

    /**
     * @var int
     */
    public $volumeState;
    protected $_name = [
        'address' => 'Address',
        'cacheMode' => 'CacheMode',
        'chapEnabled' => 'ChapEnabled',
        'chapInUser' => 'ChapInUser',
        'chunkSize' => 'ChunkSize',
        'diskId' => 'DiskId',
        'diskType' => 'DiskType',
        'enabled' => 'Enabled',
        'indexId' => 'IndexId',
        'localPath' => 'LocalPath',
        'lunId' => 'LunId',
        'name' => 'Name',
        'ossBucketName' => 'OssBucketName',
        'ossBucketRegionId' => 'OssBucketRegionId',
        'ossBucketSsl' => 'OssBucketSsl',
        'ossEndpoint' => 'OssEndpoint',
        'port' => 'Port',
        'protocol' => 'Protocol',
        'size' => 'Size',
        'state' => 'State',
        'status' => 'Status',
        'target' => 'Target',
        'totalDownload' => 'TotalDownload',
        'totalUpload' => 'TotalUpload',
        'volumeState' => 'VolumeState',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['Address'] = $this->address;
        }

        if (null !== $this->cacheMode) {
            $res['CacheMode'] = $this->cacheMode;
        }

        if (null !== $this->chapEnabled) {
            $res['ChapEnabled'] = $this->chapEnabled;
        }

        if (null !== $this->chapInUser) {
            $res['ChapInUser'] = $this->chapInUser;
        }

        if (null !== $this->chunkSize) {
            $res['ChunkSize'] = $this->chunkSize;
        }

        if (null !== $this->diskId) {
            $res['DiskId'] = $this->diskId;
        }

        if (null !== $this->diskType) {
            $res['DiskType'] = $this->diskType;
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->indexId) {
            $res['IndexId'] = $this->indexId;
        }

        if (null !== $this->localPath) {
            $res['LocalPath'] = $this->localPath;
        }

        if (null !== $this->lunId) {
            $res['LunId'] = $this->lunId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->protocol) {
            $res['Protocol'] = $this->protocol;
        }

        if (null !== $this->size) {
            $res['Size'] = $this->size;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->target) {
            $res['Target'] = $this->target;
        }

        if (null !== $this->totalDownload) {
            $res['TotalDownload'] = $this->totalDownload;
        }

        if (null !== $this->totalUpload) {
            $res['TotalUpload'] = $this->totalUpload;
        }

        if (null !== $this->volumeState) {
            $res['VolumeState'] = $this->volumeState;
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
        if (isset($map['Address'])) {
            $model->address = $map['Address'];
        }

        if (isset($map['CacheMode'])) {
            $model->cacheMode = $map['CacheMode'];
        }

        if (isset($map['ChapEnabled'])) {
            $model->chapEnabled = $map['ChapEnabled'];
        }

        if (isset($map['ChapInUser'])) {
            $model->chapInUser = $map['ChapInUser'];
        }

        if (isset($map['ChunkSize'])) {
            $model->chunkSize = $map['ChunkSize'];
        }

        if (isset($map['DiskId'])) {
            $model->diskId = $map['DiskId'];
        }

        if (isset($map['DiskType'])) {
            $model->diskType = $map['DiskType'];
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['IndexId'])) {
            $model->indexId = $map['IndexId'];
        }

        if (isset($map['LocalPath'])) {
            $model->localPath = $map['LocalPath'];
        }

        if (isset($map['LunId'])) {
            $model->lunId = $map['LunId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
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

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['Protocol'])) {
            $model->protocol = $map['Protocol'];
        }

        if (isset($map['Size'])) {
            $model->size = $map['Size'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Target'])) {
            $model->target = $map['Target'];
        }

        if (isset($map['TotalDownload'])) {
            $model->totalDownload = $map['TotalDownload'];
        }

        if (isset($map['TotalUpload'])) {
            $model->totalUpload = $map['TotalUpload'];
        }

        if (isset($map['VolumeState'])) {
            $model->volumeState = $map['VolumeState'];
        }

        return $model;
    }
}
