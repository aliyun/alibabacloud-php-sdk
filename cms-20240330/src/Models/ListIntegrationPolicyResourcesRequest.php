<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIntegrationPolicyResourcesRequest extends Model
{
    /**
     * @var string
     */
    public $kind;

    /**
     * @var string[]
     */
    public $labelSelectors;

    /**
     * @var string
     */
    public $namespace;
    protected $_name = [
        'kind' => 'kind',
        'labelSelectors' => 'labelSelectors',
        'namespace' => 'namespace',
    ];

    public function validate()
    {
        if (\is_array($this->labelSelectors)) {
            Model::validateArray($this->labelSelectors);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->labelSelectors) {
            if (\is_array($this->labelSelectors)) {
                $res['labelSelectors'] = [];
                foreach ($this->labelSelectors as $key1 => $value1) {
                    $res['labelSelectors'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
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
        if (isset($map['kind'])) {
            $model->kind = $map['kind'];
        }

        if (isset($map['labelSelectors'])) {
            if (!empty($map['labelSelectors'])) {
                $model->labelSelectors = [];
                foreach ($map['labelSelectors'] as $key1 => $value1) {
                    $model->labelSelectors[$key1] = $value1;
                }
            }
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        return $model;
    }
}
