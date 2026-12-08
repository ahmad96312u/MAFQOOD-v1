# alwaysdata deployment

GitHub Actions deploys pushes to `main`, or a manual run from Actions. Required repository secrets:

- `ALWAYSDATA_SSH_KEY`: the dedicated deployment private key, authorized for ahmad101 on alwaysdata.
- `ALWAYSDATA_KNOWN_HOSTS`: trusted host-key lines from the computer previously used to verify the SSH server.

The build runs focused regression tests and builds frontend assets on GitHub. PHP dependencies are installed from composer.lock on Linux/PHP 8.4. The server receives that verified build over host-key-checked SSH. The separate luqya-repo clone and its read-only GitHub key are not needed by this upload-based workflow.

`scripts/deploy-alwaysdata.sh` checks the fixed live directory, takes a server lock, saves a code backup outside public, enters maintenance mode, synchronizes code, refreshes caches and requests the public home page. Failed updates attempt to restore the previous code and reopen the site. An interrupted SSH connection or failed restoration can require manual recovery; this is not an atomic directory switch.

The server's .env, storage, public/storage, SQLite databases, and lang/*.json are preserved. JSON files are protected because admin edits model translations there. New default JSON translations must be merged separately. Code backups exclude these persistent data and are not database backups.

Migrations and seeders are NOT automatic. Review schema changes and back up MySQL before running required migrations manually. Never run migrate:fresh on this server.

Before the first deployment, commit the current application fixes together with the workflow and script. Deploying an older GitHub revision can undo fixes previously uploaded manually. Do not commit .env, private keys, local databases or uploads.

Backup, staging directories and upload archives accumulate under the account's home directory. Check the free plan's disk quota and remove reviewed old copies periodically. No remote deployment is verified merely by creating these files; inspect the first Actions run and test the live site.
