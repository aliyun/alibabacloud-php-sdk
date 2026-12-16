<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ForceDeleteSourceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ForceDeleteSourceResponseBody\data\remainingSources;
use AlibabaCloud\SDK\APIG\V20240327\Models\ForceDeleteSourceResponseBody\data\routes;
use AlibabaCloud\SDK\APIG\V20240327\Models\ForceDeleteSourceResponseBody\data\services;
use AlibabaCloud\SDK\APIG\V20240327\Models\ForceDeleteSourceResponseBody\data\source;

class data extends Model
{
    /**
     * @var string
     */
    public $blocker;

    /**
     * @var string
     */
    public $confirmationToken;

    /**
     * @var remainingSources[]
     */
    public $remainingSources;

    /**
     * @var routes[]
     */
    public $routes;

    /**
     * @var services[]
     */
    public $services;

    /**
     * @var source
     */
    public $source;

    /**
     * @var string
     */
    public $warning;
    protected $_name = [
        'blocker' => 'blocker',
        'confirmationToken' => 'confirmationToken',
        'remainingSources' => 'remainingSources',
        'routes' => 'routes',
        'services' => 'services',
        'source' => 'source',
        'warning' => 'warning',
    ];

    public function validate()
    {
        if (\is_array($this->remainingSources)) {
            Model::validateArray($this->remainingSources);
        }
        if (\is_array($this->routes)) {
            Model::validateArray($this->routes);
        }
        if (\is_array($this->services)) {
            Model::validateArray($this->services);
        }
        if (null !== $this->source) {
            $this->source->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blocker) {
            $res['blocker'] = $this->blocker;
        }

        if (null !== $this->confirmationToken) {
            $res['confirmationToken'] = $this->confirmationToken;
        }

        if (null !== $this->remainingSources) {
            if (\is_array($this->remainingSources)) {
                $res['remainingSources'] = [];
                $n1 = 0;
                foreach ($this->remainingSources as $item1) {
                    $res['remainingSources'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->routes) {
            if (\is_array($this->routes)) {
                $res['routes'] = [];
                $n1 = 0;
                foreach ($this->routes as $item1) {
                    $res['routes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->services) {
            if (\is_array($this->services)) {
                $res['services'] = [];
                $n1 = 0;
                foreach ($this->services as $item1) {
                    $res['services'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->source) {
            $res['source'] = null !== $this->source ? $this->source->toArray($noStream) : $this->source;
        }

        if (null !== $this->warning) {
            $res['warning'] = $this->warning;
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
        if (isset($map['blocker'])) {
            $model->blocker = $map['blocker'];
        }

        if (isset($map['confirmationToken'])) {
            $model->confirmationToken = $map['confirmationToken'];
        }

        if (isset($map['remainingSources'])) {
            if (!empty($map['remainingSources'])) {
                $model->remainingSources = [];
                $n1 = 0;
                foreach ($map['remainingSources'] as $item1) {
                    $model->remainingSources[$n1] = remainingSources::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['routes'])) {
            if (!empty($map['routes'])) {
                $model->routes = [];
                $n1 = 0;
                foreach ($map['routes'] as $item1) {
                    $model->routes[$n1] = routes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['services'])) {
            if (!empty($map['services'])) {
                $model->services = [];
                $n1 = 0;
                foreach ($map['services'] as $item1) {
                    $model->services[$n1] = services::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['source'])) {
            $model->source = source::fromMap($map['source']);
        }

        if (isset($map['warning'])) {
            $model->warning = $map['warning'];
        }

        return $model;
    }
}
