<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesResponseBody\items\userSourceBindings;

class items extends Model
{
    /**
     * @var int
     */
    public $authorizedTableCount;

    /**
     * @var string
     */
    public $customerUserId;

    /**
     * @var string[]
     */
    public $departmentNames;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $employeeId;

    /**
     * @var string
     */
    public $engineUser;

    /**
     * @var string
     */
    public $principalId;

    /**
     * @var string
     */
    public $principalType;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var userSourceBindings[]
     */
    public $userSourceBindings;

    /**
     * @var string
     */
    public $userSourceId;
    protected $_name = [
        'authorizedTableCount' => 'AuthorizedTableCount',
        'customerUserId' => 'CustomerUserId',
        'departmentNames' => 'DepartmentNames',
        'displayName' => 'DisplayName',
        'email' => 'Email',
        'employeeId' => 'EmployeeId',
        'engineUser' => 'EngineUser',
        'principalId' => 'PrincipalId',
        'principalType' => 'PrincipalType',
        'revision' => 'Revision',
        'userSourceBindings' => 'UserSourceBindings',
        'userSourceId' => 'UserSourceId',
    ];

    public function validate()
    {
        if (\is_array($this->departmentNames)) {
            Model::validateArray($this->departmentNames);
        }
        if (\is_array($this->userSourceBindings)) {
            Model::validateArray($this->userSourceBindings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authorizedTableCount) {
            $res['AuthorizedTableCount'] = $this->authorizedTableCount;
        }

        if (null !== $this->customerUserId) {
            $res['CustomerUserId'] = $this->customerUserId;
        }

        if (null !== $this->departmentNames) {
            if (\is_array($this->departmentNames)) {
                $res['DepartmentNames'] = [];
                $n1 = 0;
                foreach ($this->departmentNames as $item1) {
                    $res['DepartmentNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->email) {
            $res['Email'] = $this->email;
        }

        if (null !== $this->employeeId) {
            $res['EmployeeId'] = $this->employeeId;
        }

        if (null !== $this->engineUser) {
            $res['EngineUser'] = $this->engineUser;
        }

        if (null !== $this->principalId) {
            $res['PrincipalId'] = $this->principalId;
        }

        if (null !== $this->principalType) {
            $res['PrincipalType'] = $this->principalType;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->userSourceBindings) {
            if (\is_array($this->userSourceBindings)) {
                $res['UserSourceBindings'] = [];
                $n1 = 0;
                foreach ($this->userSourceBindings as $item1) {
                    $res['UserSourceBindings'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->userSourceId) {
            $res['UserSourceId'] = $this->userSourceId;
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
        if (isset($map['AuthorizedTableCount'])) {
            $model->authorizedTableCount = $map['AuthorizedTableCount'];
        }

        if (isset($map['CustomerUserId'])) {
            $model->customerUserId = $map['CustomerUserId'];
        }

        if (isset($map['DepartmentNames'])) {
            if (!empty($map['DepartmentNames'])) {
                $model->departmentNames = [];
                $n1 = 0;
                foreach ($map['DepartmentNames'] as $item1) {
                    $model->departmentNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Email'])) {
            $model->email = $map['Email'];
        }

        if (isset($map['EmployeeId'])) {
            $model->employeeId = $map['EmployeeId'];
        }

        if (isset($map['EngineUser'])) {
            $model->engineUser = $map['EngineUser'];
        }

        if (isset($map['PrincipalId'])) {
            $model->principalId = $map['PrincipalId'];
        }

        if (isset($map['PrincipalType'])) {
            $model->principalType = $map['PrincipalType'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['UserSourceBindings'])) {
            if (!empty($map['UserSourceBindings'])) {
                $model->userSourceBindings = [];
                $n1 = 0;
                foreach ($map['UserSourceBindings'] as $item1) {
                    $model->userSourceBindings[$n1] = userSourceBindings::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['UserSourceId'])) {
            $model->userSourceId = $map['UserSourceId'];
        }

        return $model;
    }
}
