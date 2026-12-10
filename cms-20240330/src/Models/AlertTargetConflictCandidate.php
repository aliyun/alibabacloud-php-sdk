<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictCandidate extends Model
{
    /**
     * @var string
     */
    public $candidateRef;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $identifier;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $observedAt;

    /**
     * @var string
     */
    public $originKind;

    /**
     * @var AlertTargetConflictOrigin[]
     */
    public $origins;

    /**
     * @var string
     */
    public $source;
    protected $_name = [
        'candidateRef' => 'candidateRef',
        'gmtModified' => 'gmtModified',
        'identifier' => 'identifier',
        'name' => 'name',
        'observedAt' => 'observedAt',
        'originKind' => 'originKind',
        'origins' => 'origins',
        'source' => 'source',
    ];

    public function validate()
    {
        if (\is_array($this->origins)) {
            Model::validateArray($this->origins);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->candidateRef) {
            $res['candidateRef'] = $this->candidateRef;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
        }

        if (null !== $this->identifier) {
            $res['identifier'] = $this->identifier;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->observedAt) {
            $res['observedAt'] = $this->observedAt;
        }

        if (null !== $this->originKind) {
            $res['originKind'] = $this->originKind;
        }

        if (null !== $this->origins) {
            if (\is_array($this->origins)) {
                $res['origins'] = [];
                $n1 = 0;
                foreach ($this->origins as $item1) {
                    $res['origins'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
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
        if (isset($map['candidateRef'])) {
            $model->candidateRef = $map['candidateRef'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
        }

        if (isset($map['identifier'])) {
            $model->identifier = $map['identifier'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['observedAt'])) {
            $model->observedAt = $map['observedAt'];
        }

        if (isset($map['originKind'])) {
            $model->originKind = $map['originKind'];
        }

        if (isset($map['origins'])) {
            if (!empty($map['origins'])) {
                $model->origins = [];
                $n1 = 0;
                foreach ($map['origins'] as $item1) {
                    $model->origins[$n1] = AlertTargetConflictOrigin::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        return $model;
    }
}
