<?php

namespace App\Policies;

use App\Models\Record;
use App\Models\User;

class RecordPolicy
{
    public function create(User $u): bool { return $u->canContribute(); }

    public function view(User $u, Record $r): bool
    {
        return $u->isCurator() || $r->researcher_id === $u->id;
    }

    /** Ο ερευνητής επεξεργάζεται μόνο τα δικά του· ο επιμελητής όλα. */
    public function update(User $u, Record $r): bool
    {
        return $u->isCurator() || ($u->canContribute() && $r->researcher_id === $u->id);
    }

    public function submit(User $u, Record $r): bool
    {
        return $this->update($u, $r) && $r->status === 'draft';
    }

    public function publish(User $u, Record $r): bool { return $u->isCurator(); }

    /** Απόσυρση: ο ερευνητής αποσύρει τα δικά του υλικά οποτεδήποτε. */
    public function withdraw(User $u, Record $r): bool { return $this->update($u, $r); }
}
