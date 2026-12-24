<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListIncidentInvestigationsResponseBody\incidentInvestigations;

class ListIncidentInvestigationsResponseBody extends Model
{
    /**
     * @var incidentInvestigations[]
     */
    public $incidentInvestigations;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'incidentInvestigations' => 'IncidentInvestigations',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->incidentInvestigations)) {
            Model::validateArray($this->incidentInvestigations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->incidentInvestigations) {
            if (\is_array($this->incidentInvestigations)) {
                $res['IncidentInvestigations'] = [];
                $n1 = 0;
                foreach ($this->incidentInvestigations as $item1) {
                    $res['IncidentInvestigations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['IncidentInvestigations'])) {
            if (!empty($map['IncidentInvestigations'])) {
                $model->incidentInvestigations = [];
                $n1 = 0;
                foreach ($map['IncidentInvestigations'] as $item1) {
                    $model->incidentInvestigations[$n1] = incidentInvestigations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
