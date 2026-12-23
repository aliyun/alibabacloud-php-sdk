<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sophonsoar\V20220728\Models\DescribeApiListResponseBody;

use AlibabaCloud\Dara\Model;

class apiList extends Model
{
    /**
     * @var string
     */
    public $docUrl;

    /**
     * @var bool
     */
    public $hideFlag;

    /**
     * @var string
     */
    public $popCode;

    /**
     * @var string
     */
    public $productName;

    /**
     * @var mixed[]
     */
    public $requestUrl;
    protected $_name = [
        'docUrl' => 'DocUrl',
        'hideFlag' => 'HideFlag',
        'popCode' => 'PopCode',
        'productName' => 'ProductName',
        'requestUrl' => 'RequestUrl',
    ];

    public function validate()
    {
        if (\is_array($this->requestUrl)) {
            Model::validateArray($this->requestUrl);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->docUrl) {
            $res['DocUrl'] = $this->docUrl;
        }

        if (null !== $this->hideFlag) {
            $res['HideFlag'] = $this->hideFlag;
        }

        if (null !== $this->popCode) {
            $res['PopCode'] = $this->popCode;
        }

        if (null !== $this->productName) {
            $res['ProductName'] = $this->productName;
        }

        if (null !== $this->requestUrl) {
            if (\is_array($this->requestUrl)) {
                $res['RequestUrl'] = [];
                foreach ($this->requestUrl as $key1 => $value1) {
                    $res['RequestUrl'][$key1] = $value1;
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
        if (isset($map['DocUrl'])) {
            $model->docUrl = $map['DocUrl'];
        }

        if (isset($map['HideFlag'])) {
            $model->hideFlag = $map['HideFlag'];
        }

        if (isset($map['PopCode'])) {
            $model->popCode = $map['PopCode'];
        }

        if (isset($map['ProductName'])) {
            $model->productName = $map['ProductName'];
        }

        if (isset($map['RequestUrl'])) {
            if (!empty($map['RequestUrl'])) {
                $model->requestUrl = [];
                foreach ($map['RequestUrl'] as $key1 => $value1) {
                    $model->requestUrl[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
