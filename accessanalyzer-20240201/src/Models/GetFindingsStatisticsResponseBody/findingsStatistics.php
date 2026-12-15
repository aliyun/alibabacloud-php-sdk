<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\externalAccessFindingsStatistics;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\overPrivilegedFindingsStatistics;

class findingsStatistics extends Model
{
    /**
     * @var externalAccessFindingsStatistics
     */
    public $externalAccessFindingsStatistics;

    /**
     * @var overPrivilegedFindingsStatistics
     */
    public $overPrivilegedFindingsStatistics;
    protected $_name = [
        'externalAccessFindingsStatistics' => 'ExternalAccessFindingsStatistics',
        'overPrivilegedFindingsStatistics' => 'OverPrivilegedFindingsStatistics',
    ];

    public function validate()
    {
        if (null !== $this->externalAccessFindingsStatistics) {
            $this->externalAccessFindingsStatistics->validate();
        }
        if (null !== $this->overPrivilegedFindingsStatistics) {
            $this->overPrivilegedFindingsStatistics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->externalAccessFindingsStatistics) {
            $res['ExternalAccessFindingsStatistics'] = null !== $this->externalAccessFindingsStatistics ? $this->externalAccessFindingsStatistics->toArray($noStream) : $this->externalAccessFindingsStatistics;
        }

        if (null !== $this->overPrivilegedFindingsStatistics) {
            $res['OverPrivilegedFindingsStatistics'] = null !== $this->overPrivilegedFindingsStatistics ? $this->overPrivilegedFindingsStatistics->toArray($noStream) : $this->overPrivilegedFindingsStatistics;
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
        if (isset($map['ExternalAccessFindingsStatistics'])) {
            $model->externalAccessFindingsStatistics = externalAccessFindingsStatistics::fromMap($map['ExternalAccessFindingsStatistics']);
        }

        if (isset($map['OverPrivilegedFindingsStatistics'])) {
            $model->overPrivilegedFindingsStatistics = overPrivilegedFindingsStatistics::fromMap($map['OverPrivilegedFindingsStatistics']);
        }

        return $model;
    }
}
