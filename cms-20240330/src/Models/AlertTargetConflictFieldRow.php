<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictFieldRow extends Model
{
    /**
     * @var bool
     */
    public $different;

    /**
     * @var string
     */
    public $fieldRef;

    /**
     * @var string
     */
    public $label;

    /**
     * @var AlertTargetConflictFieldValue
     */
    public $left;

    /**
     * @var string[]
     */
    public $pathSegments;

    /**
     * @var AlertTargetConflictFieldValue
     */
    public $right;
    protected $_name = [
        'different' => 'different',
        'fieldRef' => 'fieldRef',
        'label' => 'label',
        'left' => 'left',
        'pathSegments' => 'pathSegments',
        'right' => 'right',
    ];

    public function validate()
    {
        if (null !== $this->left) {
            $this->left->validate();
        }
        if (\is_array($this->pathSegments)) {
            Model::validateArray($this->pathSegments);
        }
        if (null !== $this->right) {
            $this->right->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->different) {
            $res['different'] = $this->different;
        }

        if (null !== $this->fieldRef) {
            $res['fieldRef'] = $this->fieldRef;
        }

        if (null !== $this->label) {
            $res['label'] = $this->label;
        }

        if (null !== $this->left) {
            $res['left'] = null !== $this->left ? $this->left->toArray($noStream) : $this->left;
        }

        if (null !== $this->pathSegments) {
            if (\is_array($this->pathSegments)) {
                $res['pathSegments'] = [];
                $n1 = 0;
                foreach ($this->pathSegments as $item1) {
                    $res['pathSegments'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->right) {
            $res['right'] = null !== $this->right ? $this->right->toArray($noStream) : $this->right;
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
        if (isset($map['different'])) {
            $model->different = $map['different'];
        }

        if (isset($map['fieldRef'])) {
            $model->fieldRef = $map['fieldRef'];
        }

        if (isset($map['label'])) {
            $model->label = $map['label'];
        }

        if (isset($map['left'])) {
            $model->left = AlertTargetConflictFieldValue::fromMap($map['left']);
        }

        if (isset($map['pathSegments'])) {
            if (!empty($map['pathSegments'])) {
                $model->pathSegments = [];
                $n1 = 0;
                foreach ($map['pathSegments'] as $item1) {
                    $model->pathSegments[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['right'])) {
            $model->right = AlertTargetConflictFieldValue::fromMap($map['right']);
        }

        return $model;
    }
}
