<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIntegrationPolicyResourcesShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $kind;

    /**
     * @var string
     */
    public $labelSelectorsShrink;

    /**
     * @var string
     */
    public $namespace;
    protected $_name = [
        'kind' => 'kind',
        'labelSelectorsShrink' => 'labelSelectors',
        'namespace' => 'namespace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->labelSelectorsShrink) {
            $res['labelSelectors'] = $this->labelSelectorsShrink;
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
            $model->labelSelectorsShrink = $map['labelSelectors'];
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        return $model;
    }
}
