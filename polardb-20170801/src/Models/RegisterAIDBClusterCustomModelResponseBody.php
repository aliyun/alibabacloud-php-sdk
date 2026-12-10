<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class RegisterAIDBClusterCustomModelResponseBody extends Model
{
    /**
     * @var bool
     */
    public $created;

    /**
     * @var string
     */
    public $displayModelName;

    /**
     * @var string
     */
    public $imageImportStatus;

    /**
     * @var int
     */
    public $modelId;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var string
     */
    public $ossPath;

    /**
     * @var string
     */
    public $pfsInstanceId;

    /**
     * @var string
     */
    public $pfsPath;

    /**
     * @var string
     */
    public $publicWeightId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $source;
    protected $_name = [
        'created' => 'Created',
        'displayModelName' => 'DisplayModelName',
        'imageImportStatus' => 'ImageImportStatus',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'modelType' => 'ModelType',
        'ossPath' => 'OssPath',
        'pfsInstanceId' => 'PfsInstanceId',
        'pfsPath' => 'PfsPath',
        'publicWeightId' => 'PublicWeightId',
        'requestId' => 'RequestId',
        'source' => 'Source',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->created) {
            $res['Created'] = $this->created;
        }

        if (null !== $this->displayModelName) {
            $res['DisplayModelName'] = $this->displayModelName;
        }

        if (null !== $this->imageImportStatus) {
            $res['ImageImportStatus'] = $this->imageImportStatus;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->ossPath) {
            $res['OssPath'] = $this->ossPath;
        }

        if (null !== $this->pfsInstanceId) {
            $res['PfsInstanceId'] = $this->pfsInstanceId;
        }

        if (null !== $this->pfsPath) {
            $res['PfsPath'] = $this->pfsPath;
        }

        if (null !== $this->publicWeightId) {
            $res['PublicWeightId'] = $this->publicWeightId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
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
        if (isset($map['Created'])) {
            $model->created = $map['Created'];
        }

        if (isset($map['DisplayModelName'])) {
            $model->displayModelName = $map['DisplayModelName'];
        }

        if (isset($map['ImageImportStatus'])) {
            $model->imageImportStatus = $map['ImageImportStatus'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['OssPath'])) {
            $model->ossPath = $map['OssPath'];
        }

        if (isset($map['PfsInstanceId'])) {
            $model->pfsInstanceId = $map['PfsInstanceId'];
        }

        if (isset($map['PfsPath'])) {
            $model->pfsPath = $map['PfsPath'];
        }

        if (isset($map['PublicWeightId'])) {
            $model->publicWeightId = $map['PublicWeightId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        return $model;
    }
}
