<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListManagedCollectorRuntimeVersionsResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $collectorVersion;

    /**
     * @var string[]
     */
    public $components;

    /**
     * @var string
     */
    public $exampleYaml;

    /**
     * @var bool
     */
    public $recommended;
    protected $_name = [
        'collectorVersion' => 'collectorVersion',
        'components' => 'components',
        'exampleYaml' => 'exampleYaml',
        'recommended' => 'recommended',
    ];

    public function validate()
    {
        if (\is_array($this->components)) {
            Model::validateArray($this->components);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->collectorVersion) {
            $res['collectorVersion'] = $this->collectorVersion;
        }

        if (null !== $this->components) {
            if (\is_array($this->components)) {
                $res['components'] = [];
                $n1 = 0;
                foreach ($this->components as $item1) {
                    $res['components'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->exampleYaml) {
            $res['exampleYaml'] = $this->exampleYaml;
        }

        if (null !== $this->recommended) {
            $res['recommended'] = $this->recommended;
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
        if (isset($map['collectorVersion'])) {
            $model->collectorVersion = $map['collectorVersion'];
        }

        if (isset($map['components'])) {
            if (!empty($map['components'])) {
                $model->components = [];
                $n1 = 0;
                foreach ($map['components'] as $item1) {
                    $model->components[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['exampleYaml'])) {
            $model->exampleYaml = $map['exampleYaml'];
        }

        if (isset($map['recommended'])) {
            $model->recommended = $map['recommended'];
        }

        return $model;
    }
}
