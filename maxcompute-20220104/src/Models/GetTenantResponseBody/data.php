<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool[]
     */
    public $settings;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'settings' => 'settings',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        if (\is_array($this->settings)) {
            Model::validateArray($this->settings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->settings) {
            if (\is_array($this->settings)) {
                $res['settings'] = [];
                foreach ($this->settings as $key1 => $value1) {
                    $res['settings'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['settings'])) {
            if (!empty($map['settings'])) {
                $model->settings = [];
                foreach ($map['settings'] as $key1 => $value1) {
                    $model->settings[$key1] = $value1;
                }
            }
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
