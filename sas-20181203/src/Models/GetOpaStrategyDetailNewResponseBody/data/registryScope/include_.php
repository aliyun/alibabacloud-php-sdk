<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetOpaStrategyDetailNewResponseBody\data\registryScope;

use AlibabaCloud\Dara\Model;

class include_ extends Model
{
    /**
     * @var string
     */
    public $namespace;

    /**
     * @var string
     */
    public $registry;

    /**
     * @var string
     */
    public $repository;
    protected $_name = [
        'namespace' => 'Namespace',
        'registry' => 'Registry',
        'repository' => 'Repository',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->namespace) {
            $res['Namespace'] = $this->namespace;
        }

        if (null !== $this->registry) {
            $res['Registry'] = $this->registry;
        }

        if (null !== $this->repository) {
            $res['Repository'] = $this->repository;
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
        if (isset($map['Namespace'])) {
            $model->namespace = $map['Namespace'];
        }

        if (isset($map['Registry'])) {
            $model->registry = $map['Registry'];
        }

        if (isset($map['Repository'])) {
            $model->repository = $map['Repository'];
        }

        return $model;
    }
}
