<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class AddSharesToExpressSyncResponseBody extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $message;

    /**
     * @var int
     */
    public $mnsFullSyncDelay;

    /**
     * @var string
     */
    public $mnsInnerEndpoint;

    /**
     * @var string
     */
    public $mnsPublicEndpoint;

    /**
     * @var string
     */
    public $mnsQueues;

    /**
     * @var string
     */
    public $mnsTopic;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'code' => 'Code',
        'message' => 'Message',
        'mnsFullSyncDelay' => 'MnsFullSyncDelay',
        'mnsInnerEndpoint' => 'MnsInnerEndpoint',
        'mnsPublicEndpoint' => 'MnsPublicEndpoint',
        'mnsQueues' => 'MnsQueues',
        'mnsTopic' => 'MnsTopic',
        'requestId' => 'RequestId',
        'success' => 'Success',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->mnsFullSyncDelay) {
            $res['MnsFullSyncDelay'] = $this->mnsFullSyncDelay;
        }

        if (null !== $this->mnsInnerEndpoint) {
            $res['MnsInnerEndpoint'] = $this->mnsInnerEndpoint;
        }

        if (null !== $this->mnsPublicEndpoint) {
            $res['MnsPublicEndpoint'] = $this->mnsPublicEndpoint;
        }

        if (null !== $this->mnsQueues) {
            $res['MnsQueues'] = $this->mnsQueues;
        }

        if (null !== $this->mnsTopic) {
            $res['MnsTopic'] = $this->mnsTopic;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['MnsFullSyncDelay'])) {
            $model->mnsFullSyncDelay = $map['MnsFullSyncDelay'];
        }

        if (isset($map['MnsInnerEndpoint'])) {
            $model->mnsInnerEndpoint = $map['MnsInnerEndpoint'];
        }

        if (isset($map['MnsPublicEndpoint'])) {
            $model->mnsPublicEndpoint = $map['MnsPublicEndpoint'];
        }

        if (isset($map['MnsQueues'])) {
            $model->mnsQueues = $map['MnsQueues'];
        }

        if (isset($map['MnsTopic'])) {
            $model->mnsTopic = $map['MnsTopic'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
