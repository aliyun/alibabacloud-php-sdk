<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListStatPeriodsResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $calendarCode;

    /**
     * @var string
     */
    public $calendarName;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $periodEnd;

    /**
     * @var string
     */
    public $periodStart;

    /**
     * @var string
     */
    public $periodType;

    /**
     * @var int
     */
    public $statPeriodId;
    protected $_name = [
        'calendarCode' => 'CalendarCode',
        'calendarName' => 'CalendarName',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'name' => 'Name',
        'periodEnd' => 'PeriodEnd',
        'periodStart' => 'PeriodStart',
        'periodType' => 'PeriodType',
        'statPeriodId' => 'StatPeriodId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->calendarCode) {
            $res['CalendarCode'] = $this->calendarCode;
        }

        if (null !== $this->calendarName) {
            $res['CalendarName'] = $this->calendarName;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->periodEnd) {
            $res['PeriodEnd'] = $this->periodEnd;
        }

        if (null !== $this->periodStart) {
            $res['PeriodStart'] = $this->periodStart;
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->statPeriodId) {
            $res['StatPeriodId'] = $this->statPeriodId;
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
        if (isset($map['CalendarCode'])) {
            $model->calendarCode = $map['CalendarCode'];
        }

        if (isset($map['CalendarName'])) {
            $model->calendarName = $map['CalendarName'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PeriodEnd'])) {
            $model->periodEnd = $map['PeriodEnd'];
        }

        if (isset($map['PeriodStart'])) {
            $model->periodStart = $map['PeriodStart'];
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['StatPeriodId'])) {
            $model->statPeriodId = $map['StatPeriodId'];
        }

        return $model;
    }
}
