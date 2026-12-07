<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetAgentFileTaskResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetAgentFileTaskResponseBody\data\download;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetAgentFileTaskResponseBody\data\results;

class data extends Model
{
    /**
     * @var download
     */
    public $download;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var int
     */
    public $publishedBytes;

    /**
     * @var results[]
     */
    public $results;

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
    public $taskType;

    /**
     * @var int
     */
    public $totalBytes;

    /**
     * @var string
     */
    public $uploadId;
    protected $_name = [
        'download' => 'download',
        'errorCode' => 'errorCode',
        'publishedBytes' => 'publishedBytes',
        'results' => 'results',
        'state' => 'state',
        'taskId' => 'taskId',
        'taskType' => 'taskType',
        'totalBytes' => 'totalBytes',
        'uploadId' => 'uploadId',
    ];

    public function validate()
    {
        if (null !== $this->download) {
            $this->download->validate();
        }
        if (\is_array($this->results)) {
            Model::validateArray($this->results);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->download) {
            $res['download'] = null !== $this->download ? $this->download->toArray($noStream) : $this->download;
        }

        if (null !== $this->errorCode) {
            $res['errorCode'] = $this->errorCode;
        }

        if (null !== $this->publishedBytes) {
            $res['publishedBytes'] = $this->publishedBytes;
        }

        if (null !== $this->results) {
            if (\is_array($this->results)) {
                $res['results'] = [];
                $n1 = 0;
                foreach ($this->results as $item1) {
                    $res['results'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->taskType) {
            $res['taskType'] = $this->taskType;
        }

        if (null !== $this->totalBytes) {
            $res['totalBytes'] = $this->totalBytes;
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
        if (isset($map['download'])) {
            $model->download = download::fromMap($map['download']);
        }

        if (isset($map['errorCode'])) {
            $model->errorCode = $map['errorCode'];
        }

        if (isset($map['publishedBytes'])) {
            $model->publishedBytes = $map['publishedBytes'];
        }

        if (isset($map['results'])) {
            if (!empty($map['results'])) {
                $model->results = [];
                $n1 = 0;
                foreach ($map['results'] as $item1) {
                    $model->results[$n1] = results::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['taskType'])) {
            $model->taskType = $map['taskType'];
        }

        if (isset($map['totalBytes'])) {
            $model->totalBytes = $map['totalBytes'];
        }

        if (isset($map['uploadId'])) {
            $model->uploadId = $map['uploadId'];
        }

        return $model;
    }
}
