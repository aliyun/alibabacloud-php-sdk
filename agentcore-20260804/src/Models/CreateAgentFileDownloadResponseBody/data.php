<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentFileDownloadResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentFileDownloadResponseBody\data\download;

class data extends Model
{
    /**
     * @var download
     */
    public $download;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'download' => 'download',
        'mode' => 'mode',
        'taskId' => 'taskId',
    ];

    public function validate()
    {
        if (null !== $this->download) {
            $this->download->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->download) {
            $res['download'] = null !== $this->download ? $this->download->toArray($noStream) : $this->download;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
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

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        return $model;
    }
}
