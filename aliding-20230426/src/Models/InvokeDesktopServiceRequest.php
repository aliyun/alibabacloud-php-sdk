<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models;

use AlibabaCloud\Dara\Model;

class InvokeDesktopServiceRequest extends Model
{
    /**
     * @var string
     */
    public $accountId;

    /**
     * @var string
     */
    public $contentType;

    /**
     * @var string
     */
    public $headerJson;

    /**
     * @var string
     */
    public $host;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $paramJson;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $sandboxId;
    protected $_name = [
        'accountId' => 'accountId',
        'contentType' => 'contentType',
        'headerJson' => 'headerJson',
        'host' => 'host',
        'method' => 'method',
        'paramJson' => 'paramJson',
        'path' => 'path',
        'sandboxId' => 'sandboxId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountId) {
            $res['accountId'] = $this->accountId;
        }

        if (null !== $this->contentType) {
            $res['contentType'] = $this->contentType;
        }

        if (null !== $this->headerJson) {
            $res['headerJson'] = $this->headerJson;
        }

        if (null !== $this->host) {
            $res['host'] = $this->host;
        }

        if (null !== $this->method) {
            $res['method'] = $this->method;
        }

        if (null !== $this->paramJson) {
            $res['paramJson'] = $this->paramJson;
        }

        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->sandboxId) {
            $res['sandboxId'] = $this->sandboxId;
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
        if (isset($map['accountId'])) {
            $model->accountId = $map['accountId'];
        }

        if (isset($map['contentType'])) {
            $model->contentType = $map['contentType'];
        }

        if (isset($map['headerJson'])) {
            $model->headerJson = $map['headerJson'];
        }

        if (isset($map['host'])) {
            $model->host = $map['host'];
        }

        if (isset($map['method'])) {
            $model->method = $map['method'];
        }

        if (isset($map['paramJson'])) {
            $model->paramJson = $map['paramJson'];
        }

        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['sandboxId'])) {
            $model->sandboxId = $map['sandboxId'];
        }

        return $model;
    }
}
