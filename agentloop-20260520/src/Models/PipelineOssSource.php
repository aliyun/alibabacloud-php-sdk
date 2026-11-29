<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class PipelineOssSource extends Model
{
    /**
     * @var string
     */
    public $format;

    /**
     * @var mixed[]
     */
    public $formatOptions;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $roleArn;

    /**
     * @var string
     */
    public $uri;
    protected $_name = [
        'format' => 'format',
        'formatOptions' => 'formatOptions',
        'region' => 'region',
        'roleArn' => 'roleArn',
        'uri' => 'uri',
    ];

    public function validate()
    {
        if (\is_array($this->formatOptions)) {
            Model::validateArray($this->formatOptions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->format) {
            $res['format'] = $this->format;
        }

        if (null !== $this->formatOptions) {
            if (\is_array($this->formatOptions)) {
                $res['formatOptions'] = [];
                foreach ($this->formatOptions as $key1 => $value1) {
                    $res['formatOptions'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->roleArn) {
            $res['roleArn'] = $this->roleArn;
        }

        if (null !== $this->uri) {
            $res['uri'] = $this->uri;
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
        if (isset($map['format'])) {
            $model->format = $map['format'];
        }

        if (isset($map['formatOptions'])) {
            if (!empty($map['formatOptions'])) {
                $model->formatOptions = [];
                foreach ($map['formatOptions'] as $key1 => $value1) {
                    $model->formatOptions[$key1] = $value1;
                }
            }
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['roleArn'])) {
            $model->roleArn = $map['roleArn'];
        }

        if (isset($map['uri'])) {
            $model->uri = $map['uri'];
        }

        return $model;
    }
}
