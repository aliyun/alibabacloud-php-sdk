<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentFileUploadResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentFileUploadResponseBody\data\files\staging;

class files extends Model
{
    /**
     * @var string
     */
    public $clientFileId;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var staging
     */
    public $staging;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $uploadId;
    protected $_name = [
        'clientFileId' => 'clientFileId',
        'expiresAt' => 'expiresAt',
        'staging' => 'staging',
        'state' => 'state',
        'taskId' => 'taskId',
        'uploadId' => 'uploadId',
    ];

    public function validate()
    {
        if (null !== $this->staging) {
            $this->staging->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientFileId) {
            $res['clientFileId'] = $this->clientFileId;
        }

        if (null !== $this->expiresAt) {
            $res['expiresAt'] = $this->expiresAt;
        }

        if (null !== $this->staging) {
            $res['staging'] = null !== $this->staging ? $this->staging->toArray($noStream) : $this->staging;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->uploadId) {
            $res['uploadId'] = $this->uploadId;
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
        if (isset($map['clientFileId'])) {
            $model->clientFileId = $map['clientFileId'];
        }

        if (isset($map['expiresAt'])) {
            $model->expiresAt = $map['expiresAt'];
        }

        if (isset($map['staging'])) {
            $model->staging = staging::fromMap($map['staging']);
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['uploadId'])) {
            $model->uploadId = $map['uploadId'];
        }

        return $model;
    }
}
