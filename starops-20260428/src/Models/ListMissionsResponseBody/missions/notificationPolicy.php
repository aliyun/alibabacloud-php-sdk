<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListMissionsResponseBody\missions;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\MissionConnectorTarget;

class notificationPolicy extends Model
{
    /**
     * @var MissionConnectorTarget[][]
     */
    public $hilChannels;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'hilChannels' => 'hilChannels',
        'region' => 'region',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->hilChannels)) {
            Model::validateArray($this->hilChannels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hilChannels) {
            if (\is_array($this->hilChannels)) {
                $res['hilChannels'] = [];
                foreach ($this->hilChannels as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['hilChannels'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['hilChannels'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['hilChannels'])) {
            if (!empty($map['hilChannels'])) {
                $model->hilChannels = [];
                foreach ($map['hilChannels'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->hilChannels[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->hilChannels[$key1][$n2] = MissionConnectorTarget::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
