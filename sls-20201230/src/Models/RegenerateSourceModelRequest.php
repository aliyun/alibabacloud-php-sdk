<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class RegenerateSourceModelRequest extends Model
{
    /**
     * @var string
     */
    public $language;

    /**
     * @var string[]
     */
    public $logstores;
    protected $_name = [
        'language' => 'language',
        'logstores' => 'logstores',
    ];

    public function validate()
    {
        if (\is_array($this->logstores)) {
            Model::validateArray($this->logstores);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->language) {
            $res['language'] = $this->language;
        }

        if (null !== $this->logstores) {
            if (\is_array($this->logstores)) {
                $res['logstores'] = [];
                $n1 = 0;
                foreach ($this->logstores as $item1) {
                    $res['logstores'][$n1] = $item1;
                    ++$n1;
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
        if (isset($map['language'])) {
            $model->language = $map['language'];
        }

        if (isset($map['logstores'])) {
            if (!empty($map['logstores'])) {
                $model->logstores = [];
                $n1 = 0;
                foreach ($map['logstores'] as $item1) {
                    $model->logstores[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
