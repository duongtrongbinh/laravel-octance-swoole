#!/bin/bash

# Ensure proper permissions
chmod -R 755 /var/run
chmod -R 755 /var/log/supervisor

# Start supervisor
/usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf

# Keep the container running
tail -f /var/log/supervisor/supervisord.log
