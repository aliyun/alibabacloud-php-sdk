<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\GetMetaAgentTrialPurchaseStatusResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $hasPurchasedTrialPackage;

    /**
     * @var bool
     */
    public $shouldShowInventoryReminder;
    protected $_name = [
        'hasPurchasedTrialPackage' => 'HasPurchasedTrialPackage',
        'shouldShowInventoryReminder' => 'ShouldShowInventoryReminder',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hasPurchasedTrialPackage) {
            $res['HasPurchasedTrialPackage'] = $this->hasPurchasedTrialPackage;
        }

        if (null !== $this->shouldShowInventoryReminder) {
            $res['ShouldShowInventoryReminder'] = $this->shouldShowInventoryReminder;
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
        if (isset($map['HasPurchasedTrialPackage'])) {
            $model->hasPurchasedTrialPackage = $map['HasPurchasedTrialPackage'];
        }

        if (isset($map['ShouldShowInventoryReminder'])) {
            $model->shouldShowInventoryReminder = $map['ShouldShowInventoryReminder'];
        }

        return $model;
    }
}
