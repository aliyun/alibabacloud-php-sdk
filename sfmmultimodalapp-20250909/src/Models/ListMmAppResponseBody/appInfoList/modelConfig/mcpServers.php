<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\ListMmAppResponseBody\appInfoList\modelConfig;

use AlibabaCloud\Dara\Model;

class mcpServers extends Model
{
    /**
     * @var string[]
     */
    public $allowedTools;

    /**
     * @var string
     */
    public $authorization;

    /**
     * @var string[]
     */
    public $headers;

    /**
     * @var string
     */
    public $serverLabel;

    /**
     * @var string
     */
    public $serverUrl;
    protected $_name = [
        'allowedTools' => 'AllowedTools',
        'authorization' => 'Authorization',
        'headers' => 'Headers',
        'serverLabel' => 'ServerLabel',
        'serverUrl' => 'ServerUrl',
    ];

    public function validate()
    {
        if (\is_array($this->allowedTools)) {
            Model::validateArray($this->allowedTools);
        }
        if (\is_array($this->headers)) {
            Model::validateArray($this->headers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedTools) {
            if (\is_array($this->allowedTools)) {
                $res['AllowedTools'] = [];
                $n1 = 0;
                foreach ($this->allowedTools as $item1) {
                    $res['AllowedTools'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->authorization) {
            $res['Authorization'] = $this->authorization;
        }

        if (null !== $this->headers) {
            if (\is_array($this->headers)) {
                $res['Headers'] = [];
                foreach ($this->headers as $key1 => $value1) {
                    $res['Headers'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->serverLabel) {
            $res['ServerLabel'] = $this->serverLabel;
        }

        if (null !== $this->serverUrl) {
            $res['ServerUrl'] = $this->serverUrl;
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
        if (isset($map['AllowedTools'])) {
            if (!empty($map['AllowedTools'])) {
                $model->allowedTools = [];
                $n1 = 0;
                foreach ($map['AllowedTools'] as $item1) {
                    $model->allowedTools[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Authorization'])) {
            $model->authorization = $map['Authorization'];
        }

        if (isset($map['Headers'])) {
            if (!empty($map['Headers'])) {
                $model->headers = [];
                foreach ($map['Headers'] as $key1 => $value1) {
                    $model->headers[$key1] = $value1;
                }
            }
        }

        if (isset($map['ServerLabel'])) {
            $model->serverLabel = $map['ServerLabel'];
        }

        if (isset($map['ServerUrl'])) {
            $model->serverUrl = $map['ServerUrl'];
        }

        return $model;
    }
}
