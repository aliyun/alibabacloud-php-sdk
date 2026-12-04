<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class OperateOdpsCatalogRequest extends Model
{
    /**
     * @var string
     */
    public $body;

    /**
     * @var string[]
     */
    public $headers;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $pathName;

    /**
     * @var string[]
     */
    public $searchParams;
    protected $_name = [
        'body' => 'body',
        'headers' => 'headers',
        'method' => 'method',
        'pathName' => 'pathName',
        'searchParams' => 'searchParams',
    ];

    public function validate()
    {
        if (\is_array($this->headers)) {
            Model::validateArray($this->headers);
        }
        if (\is_array($this->searchParams)) {
            Model::validateArray($this->searchParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['body'] = $this->body;
        }

        if (null !== $this->headers) {
            if (\is_array($this->headers)) {
                $res['headers'] = [];
                foreach ($this->headers as $key1 => $value1) {
                    $res['headers'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->method) {
            $res['method'] = $this->method;
        }

        if (null !== $this->pathName) {
            $res['pathName'] = $this->pathName;
        }

        if (null !== $this->searchParams) {
            if (\is_array($this->searchParams)) {
                $res['searchParams'] = [];
                foreach ($this->searchParams as $key1 => $value1) {
                    $res['searchParams'][$key1] = $value1;
                }
            }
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
        if (isset($map['body'])) {
            $model->body = $map['body'];
        }

        if (isset($map['headers'])) {
            if (!empty($map['headers'])) {
                $model->headers = [];
                foreach ($map['headers'] as $key1 => $value1) {
                    $model->headers[$key1] = $value1;
                }
            }
        }

        if (isset($map['method'])) {
            $model->method = $map['method'];
        }

        if (isset($map['pathName'])) {
            $model->pathName = $map['pathName'];
        }

        if (isset($map['searchParams'])) {
            if (!empty($map['searchParams'])) {
                $model->searchParams = [];
                foreach ($map['searchParams'] as $key1 => $value1) {
                    $model->searchParams[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
